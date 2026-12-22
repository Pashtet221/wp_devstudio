<?php
/**
 * Lightweight, local anti-spam primitives for lead forms.
 *
 * @package WPDevStudio
 */

defined('ABSPATH') || exit;

/** Return the visitor IP, trusting forwarded headers only for configured proxies. */
function wpds_form_client_ip() {
	$remote = isset($_SERVER['REMOTE_ADDR']) ? trim((string) wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
	$remote = filter_var($remote, FILTER_VALIDATE_IP) ? $remote : '0.0.0.0';
	$trusted_proxies = (array) apply_filters('wpds_form_trusted_proxies', []);

	if (in_array($remote, $trusted_proxies, true) && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$forwarded = explode(',', (string) wp_unslash($_SERVER['HTTP_X_FORWARDED_FOR']));
		// Walk from the trusted end. The leftmost value may be supplied by a visitor.
		foreach (array_reverse($forwarded) as $entry) {
			$candidate = trim($entry);
			if (!filter_var($candidate, FILTER_VALIDATE_IP)) {
				break;
			}
			if (!in_array($candidate, $trusted_proxies, true)) {
				return $candidate;
			}
		}
	}

	return $remote;
}

/** Create a signed render-time token; the timestamp cannot be changed by a client. */
function wpds_form_time_token($form_id) {
	$timestamp = time();
	$payload = $form_id . '|' . $timestamp;
	return $timestamp . '.' . hash_hmac('sha256', $payload, wp_salt('nonce'));
}

/** Verify the signed render-time token and return its age, or false. */
function wpds_form_time_token_age($token, $form_id) {
	if (!is_string($token) || !preg_match('/^(\d{10})\.([a-f0-9]{64})$/', $token, $matches)) {
		return false;
	}

	$timestamp = (int) $matches[1];
	$expected = hash_hmac('sha256', $form_id . '|' . $timestamp, wp_salt('nonce'));
	if (!hash_equals($expected, $matches[2])) {
		return false;
	}

	$age = time() - $timestamp;
	return ($age >= 0 && $age <= 12 * HOUR_IN_SECONDS) ? $age : false;
}

/** Override in wp-config.php. */
if (!defined('WPDS_RECAPTCHA_MIN_SCORE')) {
	define('WPDS_RECAPTCHA_MIN_SCORE', 0.7);
}

function wpds_form_reject($reason, $message = 'Не удалось проверить заявку. Обновите страницу и попробуйте ещё раз.', $status = 400) {
	wpds_lead_status('rejected', $reason);
	$messages = [
		'nonce' => 'Страница устарела. Повторите отправку, данные остались в форме.',
		'time_trap' => 'Подождите несколько секунд и повторите отправку.',
		'honeypot' => 'Проверьте автозаполнение браузера и повторите отправку.',
		'score' => 'Проверка reCAPTCHA не пройдена. Повторите позже или напишите нам в Telegram.',
		'invalid_or_reused_token' => 'Проверка reCAPTCHA не удалась. Повторите отправку.',
		'google_timeout_or_duplicate' => 'Время проверки истекло. Повторите отправку.',
		'expired_token' => 'Время проверки истекло. Повторите отправку.',
		'invalid_challenge_time' => 'Не удалось проверить время reCAPTCHA. Повторите попытку позже.',
	];
	$message = $messages[$reason] ?? $message;
	// Only internal reason codes. Suppress bursts without storing request metadata.
	$key = 'wpds_log_' . $reason;
	if (!get_transient($key)) {
		set_transient($key, 1, 60);
		error_log('[WPDS form] reason=' . $reason);
	}
	$retry_token = in_array($reason, ['expired_token', 'google_timeout_or_duplicate'], true);
	if (!empty($GLOBALS['wpds_cf7_validating'])) {
		if ($retry_token) {
			$GLOBALS['wpds_cf7_validating']->add_result_props(['retry_token' => true]);
		}
		throw new WPDS_CF7_Rejection($message);
	}
	if (wp_doing_ajax()) {
		wp_send_json_error(['message' => $message, 'retry_token' => $retry_token], $status);
	}
	wp_die(esc_html($message), '', ['response' => $status, 'back_link' => true]);
}

/** Serialize transient read/modify/write across PHP workers on MySQL/MariaDB. */
function wpds_form_reserve($scope, $value, $ttl, $limit = 1) {
	global $wpdb;
	$key = hash_hmac('sha256', $scope . ':' . $value, wp_salt('auth'));
	if (1 !== (int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)', $key))) {
		wpds_form_reject('lock_unavailable', 'Сервис занят. Повторите попытку позже.', 503);
	}
	$now = microtime(true);
	$stored = false;
	try {
		$times = array_filter((array) get_transient($key), static function ($time) use ($now, $ttl) {
			return $time > $now - $ttl;
		});
		if (count($times) >= $limit) {
			return false;
		}
		$times[] = $now;
		$stored = set_transient($key, array_values($times), $ttl + 1);
	} finally {
		$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $key));
	}
	if (!$stored) {
		wpds_form_reject('storage_unavailable', 'Сервис занят. Повторите попытку позже.', 503);
	}
	return $key;
}

function wpds_form_verify_google($token, $action) {
	if (!trim($token) || strlen($token) > 8192) {
		wpds_form_reject('missing_token');
	}
	$response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', [
		'timeout' => 8,
		'redirection' => 0,
		'body' => ['secret' => wpds_recaptcha_secret(), 'response' => $token],
	]);
	if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
		wpds_form_reject('google_unavailable', 'Проверка временно недоступна. Попробуйте позже.', 503);
	}
	$data = json_decode(wp_remote_retrieve_body($response), true);
	if (($data['success'] ?? false) !== true) {
		$codes = (array) ($data['error-codes'] ?? []);
		if (in_array('timeout-or-duplicate', $codes, true)) {
			wpds_form_reject('google_timeout_or_duplicate');
		}
		if (array_intersect(['invalid-input-secret', 'missing-input-secret'], $codes)) {
			wpds_form_reject('google_configuration', 'Проверка временно недоступна. Напишите нам в Telegram.', 503);
		}
		wpds_form_reject('invalid_or_reused_token');
	}
	if (($data['action'] ?? '') !== $action) {
		wpds_form_reject('wrong_action');
	}
	if (!in_array($data['hostname'] ?? '', ['wpdevstudio.ru', 'www.wpdevstudio.ru'], true)) {
		wpds_form_reject('wrong_host');
	}
	$score = $data['score'] ?? null;
	if ((!is_float($score) && !is_int($score)) || !is_finite($score) || $score < WPDS_RECAPTCHA_MIN_SCORE || $score > 1) {
		wpds_form_reject('score');
	}
	$ts = $data['challenge_ts'] ?? '';
	$issued = is_string($ts) && preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(?:\.\d+)?(?:Z|[+-]\d\d:\d\d)$/D', $ts) ? strtotime($ts) : false;
	if (!$issued || $issued > time() + 5) {
		wpds_form_reject('invalid_challenge_time');
	}
	if (time() - $issued > 120) {
		wpds_form_reject('expired_token');
	}
	// Google enforces single use. Also guard against duplicate successful responses.
	if (!wpds_form_reserve('token', $token, 125)) {
		wpds_form_reject('replay');
	}
}

function wpds_form_valid_phone($value) {
	return preg_match('/^\+?[0-9() .-]{6,40}$/D', $value)
		&& preg_match('/^[0-9]{6,15}$/D', preg_replace('/\D/', '', $value));
}

function wpds_form_definitions() {
	return [
		'wpds_notify' => ['nonce', 'wpds_notify', 'company', '', ''],
		// nonce field, nonce action, trap, signed render time, consent
		'smart_contact_form' => ['_scf_nonce', 'smart_contact_form_submit', 'website', '_scf_time', 'agree'],
		'wpds_contact' => ['_wpds_nonce', 'wpds_contact_submit', 'company', '_wpds_time', 'agree'],
		'ds_bottom_form' => ['nonce', 'ds_bottom_form_nonce', 'company', '', 'agree'],
		'wpds_plugin_request' => ['nonce', 'wpds_plugin_request', 'company', '', ''],
		'post_cta_submit' => ['post_cta_nonce', 'post_cta_ajax_nonce', 'pcf_website', '', ''],
		'wpds_home_calculator' => ['_wpds_calc_nonce', 'wpds_home_calculator_submit', 'company_site', '_wpds_calc_time', 'calc_agree'],
	];
}

function wpds_form_guard($action, $raw) {
	unset($GLOBALS['wpds_current_lead']);
	[$nonce, $context, $trap, $clock, $consent] = wpds_form_definitions()[$action];
	if (!wpds_form_reserve('ip', inet_pton(wpds_form_client_ip()), 60, 3)) {
		wpds_form_reject('rate_limit', 'Слишком много попыток. Попробуйте через минуту.', 429);
	}
	if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
		wpds_form_reject('method');
	}
	foreach ($raw as $field) {
		if (!is_string($field) || strlen($field) > 65536 || strpos($field, chr(0)) !== false) {
			wpds_form_reject('field_type');
		}
	}
	$p = wp_unslash($raw);
	if (!wp_verify_nonce($p[$nonce] ?? '', $context)) {
		wpds_form_reject('nonce');
	}
	if (!wpds_lead_trap_empty($action, $trap, $p)) {
		wpds_form_reject('honeypot');
	}
	if ($consent && ($p[$consent] ?? '') !== '1') {
		wpds_form_reject('consent', 'Подтвердите согласие на обработку данных.', 422);
	}
	$GLOBALS['wpds_current_lead'] = wpds_lead_record($action, $p);
	wpds_lead_status('checking');
	if ($clock) {
		$age = wpds_form_time_token_age($p[$clock] ?? '', $action);
		if ($age === false || $age < ($action === 'wpds_contact' ? 2 : 3)) {
			wpds_form_reject('time_trap');
		}
	}
	foreach (['name'=>100, 'calc_name'=>100, 'contact'=>160, 'task'=>3000, 'calc_task'=>3000, 'message'=>3000, 'comment'=>3000, 'email'=>254] as $field => $max) {
		if (mb_strlen($p[$field] ?? '') > $max) {
			wpds_form_reject('length', 'Сократите текст заявки или проверьте контакт.', 422);
		}
	}
	if ($action === 'smart_contact_form') {
		if (($p['plugin_plan'] ?? '') !== '' && !isset(wpds_plugin_plans()[$p['plugin_plan']])) {
			wpds_form_reject('plugin_plan', 'Выберите тариф из списка.', 422);
		}
		$plugin_url = $p['plugin_url'] ?? '';
		if ($plugin_url !== '' && (strlen($plugin_url) > 2048 || !preg_match('~^https?://~i', $plugin_url)
			|| !filter_var($plugin_url, FILTER_VALIDATE_URL) || wp_parse_url($plugin_url, PHP_URL_USER) !== null)) {
			wpds_form_reject('plugin_url', 'Проверьте ссылку на плагин. Начните с https:// или http://.', 422);
		}
	}
	$url = trim($p[$action === 'smart_contact_form' ? 'site_url' : 'website'] ?? '');
	if (preg_match('~^[a-z][a-z0-9+.-]*://~i', $url) && !preg_match('~^https?://~i', $url)) {
		wpds_form_reject('url', 'Проверьте адрес сайта.', 422);
	}
	if ($url !== '' && !preg_match('~^https?://~i', $url)) {
		$url = 'https://' . $url;
	}
	if ($url && (strlen($url) > 2048 || !filter_var($url, FILTER_VALIDATE_URL) || wp_parse_url($url, PHP_URL_USER) !== null)) {
		wpds_form_reject('url', 'Проверьте адрес сайта.', 422);
	}
	if (in_array($action, ['ds_bottom_form', 'wpds_contact', 'wpds_home_calculator'], true)
		&& !wpds_form_valid_phone(trim($p[$action === 'wpds_home_calculator' ? 'calc_phone' : 'phone'] ?? ''))) {
		wpds_form_reject('phone', 'Проверьте номер телефона.', 422);
	}
	if (in_array($action, ['smart_contact_form', 'wpds_plugin_request', 'post_cta_submit'], true)) {
		$contact = trim($p['contact'] ?? '');
		$type = $action === 'smart_contact_form' ? ($p['contact_type'] ?? '') : 'any';
		$valid = [
			'email' => (bool) is_email($contact),
			'phone' => wpds_form_valid_phone($contact),
			'telegram' => (bool) preg_match('~^(?:@|(?:https?://)?t\.me/)?[a-zA-Z][a-zA-Z0-9_]{2,31}$~D', $contact),
		];
		$valid['whatsapp'] = $valid['phone'];
		if ($action === 'smart_contact_form' && $type === 'phone' && strlen(preg_replace('/\D/', '', $contact)) < 10) {
			$valid['phone'] = false;
		}
		$accepted = $action === 'smart_contact_form' ? ($valid[$type] ?? false) : in_array(true, $valid, true);
		if (!$accepted || (($p['email'] ?? '') !== '' && !is_email($p['email']))) {
			wpds_form_reject('contact', 'Проверьте контакт для связи.', 422);
		}
	}
	wpds_form_verify_google($p['g-recaptcha-response'] ?? '', $action);
}

/** Reserve before transport, release on failure so a legitimate retry can succeed. */
function wpds_form_reserve_lead($fields) {
	$normalized = array_map(static function ($field) {
		return mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $field)));
	}, $fields);
	$key = wpds_form_reserve('lead', wp_json_encode($normalized), 300);
	if (!$key) {
		wpds_form_reject('duplicate', 'Такая заявка уже принята или обрабатывается.', 409);
	}
	return $key;
}

function wpds_form_mail($fields, ...$args) {
	$key = wpds_form_reserve_lead($fields);
	$sent = false;
	try {
		$sent = wp_mail(...$args);
		return $sent;
	} finally {
		wpds_lead_status($sent ? 'sent' : 'mail_error');
		if (!$sent) {
			delete_transient($key);
		}
	}
}

function wpds_form_success($data) {
	$data['lead_id'] = wp_generate_uuid4();
	wp_send_json_success($data);
}
