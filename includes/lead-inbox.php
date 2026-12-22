<?php
defined('ABSPATH') || exit;

// Keep unfinished forms out of posts, search, revisions and the public REST API.
function wpds_lead_table() {
	global $wpdb;
	$table = $wpdb->prefix . 'wpds_leads';
	if (get_option('wpds_lead_schema') !== '1') {
		$charset = $wpdb->get_charset_collate();
		$created = $wpdb->query("CREATE TABLE IF NOT EXISTS $table (
			id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
			draft_hash char(64) NOT NULL UNIQUE,
			revision bigint unsigned NOT NULL,
			changed datetime NOT NULL,
			form_name varchar(64) NOT NULL,
			source_path varchar(1024) NOT NULL,
			fields_json mediumtext NOT NULL,
			state varchar(32) NOT NULL,
			reason varchar(64) NOT NULL,
			KEY changed (changed)
		) $charset");
		if ($created === false) {
			return false;
		}
		update_option('wpds_lead_schema', '1', false);
	}
	return $table;
}

function wpds_lead_labels() {
	return [
		'name' => 'Имя', 'contact' => 'Контакт', 'contact_type' => 'Способ связи',
		'phone' => 'Телефон', 'email' => 'Email', 'site_url' => 'Сайт', 'website' => 'Сайт',
		'plugin_plan' => 'Тариф', 'plugin_url' => 'Текущий плагин',
		'task' => 'Задача', 'message' => 'Сообщение', 'comment' => 'Комментарий',
		'calc_name' => 'Имя', 'calc_phone' => 'Телефон', 'calc_task' => 'Задача',
		'calc_payload' => 'Параметры расчёта', 'product_id' => 'ID плагина',
	];
}

function wpds_lead_trap_empty($form, $trap, $p) {
	// Support cached pages that still use the old website trap.
	if ($form === 'smart_contact_form' && isset($p['scf_extra'])) {
		return $p['scf_extra'] === '' && ($p['website'] ?? '') === '';
	}
	return ($p[$trap] ?? null) === '';
}

function wpds_lead_record($form, $p) {
	$fields = [];
	foreach (wpds_lead_labels() as $key => $label) {
		if ($key === 'website' && $form === 'smart_contact_form') {
			continue; // Legacy honeypot.
		}
		if (isset($p[$key]) && is_string($p[$key]) && trim($p[$key]) !== '') {
			$limit = $key === 'calc_payload' ? 16000 : 3000;
			$fields[$key] = sanitize_textarea_field(mb_substr($p[$key], 0, $limit));
		}
	}
	$path = wp_parse_url(wp_unslash($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH);
	if (!empty($p['lead_path']) && is_string($p['lead_path'])) {
		$path = wp_parse_url($p['lead_path'], PHP_URL_PATH);
	}
	// Never retain tracking parameters, fragments, IP addresses, nonces or captcha tokens.
	$key = $p['lead_key'] ?? '';
	if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/D', $key)) {
		$key = wp_generate_uuid4();
	}
	return [
		'hash' => hash_hmac('sha256', $form . ':' . $key, wp_salt('auth')),
		'revision' => min(1000000000, absint($p['lead_revision'] ?? 0)),
		'form' => $form,
		'path' => mb_substr('/' . ltrim(sanitize_text_field((string) $path), '/'), 0, 1024),
		'fields' => $fields,
	];
}

function wpds_lead_write($record, $state, $reason = '') {
	global $wpdb;
	if (!$record || !$record['fields']) {
		return false;
	}
	$table = wpds_lead_table();
	if (!$table) {
		return false;
	}
	// A delayed autosave must never undo a final submission or overwrite newer edits.
	$condition = "state <> 'sent' AND revision <= VALUES(revision)";
	if ($state === 'draft') {
		$condition .= " AND state IN ('draft','rejected','mail_error')";
	}
	$updates = [];
	foreach (['changed', 'source_path', 'fields_json', 'reason', 'revision', 'state'] as $column) {
		$updates[] = "$column = IF($condition, VALUES($column), $column)";
	}
	$sql = "INSERT INTO $table (draft_hash, revision, changed, form_name, source_path, fields_json, state, reason)
		VALUES (%s, %d, UTC_TIMESTAMP(), %s, %s, %s, %s, %s)
		ON DUPLICATE KEY UPDATE " . implode(', ', $updates);
	// A database error must not print or log a query containing contact details.
	$previous = $wpdb->suppress_errors();
	try {
		$result = $wpdb->query($wpdb->prepare($sql, $record['hash'], $record['revision'], $record['form'],
			$record['path'], wp_json_encode($record['fields'], JSON_UNESCAPED_UNICODE), $state, $reason));
	} finally {
		$wpdb->suppress_errors($previous);
	}
	if ($result === false) {
		error_log('[WPDS form] reason=inbox_unavailable');
	}
	return $result !== false;
}

function wpds_lead_status($state, $reason = '') {
	wpds_lead_write($GLOBALS['wpds_current_lead'] ?? null, $state, $reason);
}

// Both endpoints are write-only or issue public form credentials. Neither returns contact data.
function wpds_lead_ajax() {
	global $wpdb;
	$p = wp_unslash($_POST);
	$form = $p['lead_form'] ?? '';
	$forms = wpds_form_definitions();
	if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !is_string($form) || !isset($forms[$form])) {
		wp_send_json_error([], 400);
	}
	[$nonce, $context, $trap, $clock, $consent] = $forms[$form];
	if (($p['action'] ?? '') === 'wpds_lead_prepare') {
		nocache_headers();
		$fields = [$nonce => wp_create_nonce($context)];
		if (!empty($p['wpds_profile']) && is_user_logged_in()) {
			$fields['_wpnonce'] = wp_create_nonce('wp_rest');
		}
		$delay = 0;
		if ($clock) {
			$age = wpds_form_time_token_age($p[$clock] ?? '', $form);
			if ($age === false || $age > 11 * HOUR_IN_SECONDS) {
				$fields[$clock] = wpds_form_time_token($form);
				$age = 0;
			}
			$delay = max(0, ($form === 'wpds_contact' ? 2 : 3) - $age);
		}
		wp_send_json_success(['fields' => $fields, 'delay' => $delay]);
	}
	foreach ($p as $value) {
		if (!is_string($value) || strlen($value) > 65536) {
			wp_send_json_error([], 400);
		}
	}
	if (!wp_verify_nonce($p[$nonce] ?? '', $context) || !wpds_lead_trap_empty($form, $trap, $p)
		|| !preg_match('/^[a-f0-9]{64}$/D', $p['lead_key'] ?? '')
		|| ($p[$consent ?: 'draft_consent'] ?? '') !== '1') {
		wp_send_json_error([], 403);
	}
	$ip = inet_pton(wpds_form_client_ip());
	if (!wpds_form_reserve('autosave', $ip, 60, 30)) {
		wp_send_json_error([], 429);
	}
	$record = wpds_lead_record($form, $p);
	if (!array_diff_key($record['fields'], array_flip(['contact_type', 'product_id', 'calc_payload']))) {
		wp_send_json_error([], 400);
	}
	$table = wpds_lead_table();
	if (!$table) {
		wp_send_json_error([], 503);
	}
	$exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE draft_hash = %s", $record['hash']));
	if (!$exists && !wpds_form_reserve('new_draft', $ip, 60, 3)) {
		wp_send_json_error([], 429);
	}
	if (!wpds_lead_write($record, 'draft')) {
		wp_send_json_error([], 503);
	}
	wp_send_json_success(['saved' => true]);
}

foreach (['wpds_lead_prepare', 'wpds_lead_save'] as $wpds_endpoint) {
	add_action('wp_ajax_' . $wpds_endpoint, 'wpds_lead_ajax');
	add_action('wp_ajax_nopriv_' . $wpds_endpoint, 'wpds_lead_ajax');
}

add_action('init', static function () {
	if (!wp_next_scheduled('wpds_lead_cleanup')) {
		wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'wpds_lead_cleanup');
	}
});
add_action('wpds_lead_cleanup', static function () {
	global $wpdb;
	$table = wpds_lead_table();
	if ($table) {
		$wpdb->query("DELETE FROM $table WHERE state <> 'sent' AND changed < UTC_TIMESTAMP() - INTERVAL 7 DAY");
	}
});

add_action('admin_menu', static function () {
	add_menu_page('Заявки', 'Заявки', 'manage_options', 'wpds-leads', 'wpds_lead_admin', 'dashicons-email-alt');
});

function wpds_lead_admin() {
	global $wpdb;
	if (!current_user_can('manage_options')) {
		wp_die('Нет доступа.');
	}
	$table = wpds_lead_table();
	if (!$table) {
		wp_die('Не удалось открыть журнал заявок.');
	}
	$states = [
		'draft' => 'Не отправлена', 'checking' => 'Отправка не завершена',
		'rejected' => 'Проверка не пройдена', 'mail_error' => 'Ошибка почты', 'sent' => 'Передана почтовой системе',
	];
	$forms = [
		'smart_contact_form' => 'Обратная связь', 'wpds_contact' => 'Консультация',
		'wpds_notify' => 'Уведомление об открытии',
		'ds_bottom_form' => 'Нижняя форма', 'post_cta_submit' => 'Статья',
		'wpds_plugin_request' => 'Плагин', 'wpds_home_calculator' => 'Калькулятор',
	];
	$reasons = [
		'score' => 'Низкая оценка reCAPTCHA', 'invalid_or_reused_token' => 'Недействительный токен',
		'google_timeout_or_duplicate' => 'Google отклонил просроченный или использованный токен',
		'invalid_challenge_time' => 'Некорректное время проверки Google',
		'expired_token' => 'Возраст проверки Google превышает 120 секунд', 'wrong_host' => 'Домен не совпал',
		'wrong_action' => 'Действие не совпало', 'google_unavailable' => 'Google недоступен',
		'google_configuration' => 'Проверьте секретный ключ reCAPTCHA', 'missing_token' => 'Нет токена',
		'time_trap' => 'Слишком быстро или устарела страница', 'duplicate' => 'Повтор заявки',
		'contact' => 'Некорректный контакт', 'url' => 'Некорректный адрес сайта',
	];
	$page = max(1, absint($_GET['paged'] ?? 1));
	$filter = sanitize_key($_GET['state'] ?? '');
	$where = isset($states[$filter]) ? $wpdb->prepare(' WHERE state = %s', $filter) : '';
	$rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table $where ORDER BY changed DESC, id DESC LIMIT 26 OFFSET %d", ($page - 1) * 25));
	$labels = wpds_lead_labels();
	?>
	<div class="wrap">
		<h1>Заявки</h1>
		<p>Неотправленные и отклонённые заявки удаляются через 7 дней. Контакты в них не проверены. Передача почтовой системе не гарантирует доставку.</p>
		<p>
			<?php foreach (['' => 'Все'] + $states as $key => $label) : ?>
				<a class="button" href="<?php echo esc_url(add_query_arg(['state' => $key, 'paged' => 1])); ?>"><?php echo esc_html($label); ?></a>
			<?php endforeach; ?>
		</p>
		<table class="widefat striped">
			<thead><tr><th>Дата и форма</th><th>Статус</th><th>Страница</th><th>Данные заявки</th></tr></thead>
			<tbody>
			<?php foreach (array_slice($rows, 0, 25) as $row) : ?>
				<tr>
					<td>#<?php echo (int) $row->id; ?> · <?php echo esc_html(get_date_from_gmt($row->changed)); ?><br><?php echo esc_html($forms[$row->form_name] ?? 'Форма'); ?></td>
					<td><?php echo esc_html($states[$row->state] ?? 'Неизвестно'); ?><br><?php echo esc_html($reasons[$row->reason] ?? $row->reason); ?></td>
					<td style="overflow-wrap:anywhere"><a href="<?php echo esc_url(home_url($row->source_path)); ?>"><?php echo esc_html(rawurldecode($row->source_path)); ?></a></td>
					<td style="overflow-wrap:anywhere">
						<?php foreach (json_decode($row->fields_json, true) ?: [] as $field => $value) : ?>
							<strong><?php echo esc_html($labels[$field] ?? $field); ?></strong> <?php echo nl2br(esc_html($value)); ?><br>
						<?php endforeach; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php if ($page > 1) : ?><a href="<?php echo esc_url(add_query_arg('paged', $page - 1)); ?>">← Назад</a><?php endif; ?>
		<?php if (count($rows) > 25) : ?><a href="<?php echo esc_url(add_query_arg('paged', $page + 1)); ?>">Далее →</a><?php endif; ?>
	</div>
	<?php
}
