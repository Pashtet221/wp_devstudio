<?php
/** Theme-owned CF7 forms. The option maps trusted CF7 IDs to the existing guard profiles. */
defined('ABSPATH') || exit;

class WPDS_CF7_Rejection extends RuntimeException {}

add_action('wp_enqueue_scripts', static function () {
	if (class_exists('WPCF7_ContactForm')) {
		$path = 'assets/css/contact-form-7.css';
		wp_enqueue_style('wpds-contact-form-7', get_theme_file_uri($path), [], itb_company_asset_version($path));
	}
}, 30);

function wpds_cf7_profiles() {
	// Title, guard, CSS classes, initial mail body.
	return [
		'smart' => ['Обратная связь', 'smart_contact_form', 'TariffsWithForm_form__vFheN',
			"Имя: [lead_name]\nКонтакт ([contact_type]): [contact]\nСайт: [site_url]\nЗадача: [task]"],
		'bottom' => ['Обсудить проект', 'ds_bottom_form', 'ContactForm__form ContactForm_form__ZgtPw',
			"Телефон: [phone]\nСайт: [website]\nЗадача: [task]"],
		'article' => ['Заявка из статьи', 'post_cta_submit', 'postCta__form',
			"Имя: [lead_name]\nКонтакт: [contact]\nЗадача: [message]"],
		'case' => ['Обсудить кейс', 'smart_contact_form', 'wpds-case-cta__form',
			"Имя: [lead_name]\nТелефон: [contact]"],
		'plugin' => ['Заявка на плагин', 'wpds_plugin_request', 'pluginOrderForm',
			"Контакт: [contact]\nСайт: [website]\nКомментарий: [lead_comment]"],
		'calculator' => ['Калькулятор', 'wpds_home_calculator', 'wpds-calculator-contact',
			"Имя: [calc_name]\nТелефон: [calc_phone]\nЗадача: [calc_task]"],
		'notify' => ['Уведомить об открытии', 'wpds_notify', 'form', 'Email: [email]'],
	];
}

// Seed once, without touching unrelated forms or overwriting subsequent editor changes.
add_action('wp_loaded', function () {
	if (!class_exists('WPCF7_ContactForm')) {
		return;
	}
	$ids = get_option('wpds_cf7_ids', []);
	$missing = array_diff_key(wpds_cf7_profiles(), $ids);
	if (!$missing) {
		return;
	}
	global $wpdb;
	$lock = 'wpds_cf7_' . md5(DB_NAME . $wpdb->prefix);
	if (1 !== (int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock))) {
		return;
	}
	try {
		$ids = get_option('wpds_cf7_ids', []);
		foreach (array_diff_key($missing, $ids) as $key => [$title, , , $body]) {
			$template = file_get_contents(__DIR__ . '/cf7/' . $key . '.html');
			if (!$template) {
				continue;
			}
			$form = WPCF7_ContactForm::get_template(['title' => 'WPDevStudio — ' . $title, 'locale' => 'ru_RU']);
			$mail = $form->prop('mail');
			$mail['subject'] = 'WPDevStudio — ' . $title;
			$mail['recipient'] = implode(', ', wpds_get_form_notification_recipients(get_option('admin_email')));
			$mail['additional_headers'] = '';
			$mail['body'] = $body . "\nСтраница: [_url]";
			$messages = array_merge($form->prop('messages'), [
				'mail_sent_ok' => 'Спасибо! Заявка отправлена.',
				'mail_sent_ng' => 'Не удалось отправить заявку. Повторите попытку или напишите в Telegram.',
				'validation_error' => 'Проверьте выделенные поля.',
				'invalid_required' => 'Заполните это поле.',
				'invalid_too_short' => 'Введите более подробный текст.',
				'invalid_email' => 'Проверьте адрес электронной почты.',
				'invalid_tel' => 'Проверьте телефон.',
			]);
			$form->set_properties(['form' => $template, 'mail' => $mail, 'messages' => $messages]);
			$id = $form->save();
			if ($id) {
				$ids[$key] = (int) $id;
				update_option('wpds_cf7_ids', $ids);
			}
		}
	} finally {
		$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
	}
});

function wpds_cf7_render($key, $args = []) {
	$id = get_option('wpds_cf7_ids', [])[$key] ?? 0;
	if (!$id || !class_exists('WPCF7_ContactForm') || get_post_status($id) !== 'publish') {
		return '';
	}
	$form = WPCF7_ContactForm::get_instance($id);
	if (!$form) {
		return '';
	}
	[, $action, $classes] = wpds_cf7_profiles()[$key];
	[$nonce, $context, $trap, $clock] = wpds_form_definitions()[$action];
	$fields = ['wpds_profile' => $action, $nonce => wp_create_nonce($context)];
	if (is_user_logged_in()) {
		$fields['_wpnonce'] = wp_create_nonce('wp_rest');
	}
	if ($clock) {
		$fields[$clock] = wpds_form_time_token($action);
	}
	if ('smart' === $key) {
		$template = $form->prop('form');
		if (($args['show_site_url'] ?? '') !== 'yes') {
			$template = preg_replace('~<!--shop-->.*?<!--/shop-->~s', '', $template);
		}
		$form->set_properties(['form' => $template]);
	} elseif ('case' === $key) {
		$fields += ['task' => $args['task'], 'contact_type' => 'phone'];
	} elseif ('plugin' === $key) {
		$fields['product_id'] = $args['product_id'];
	} elseif ('calculator' === $key) {
		$fields['calc_post_id'] = $args['calc_post_id'];
	}
	$hidden = static function ($existing) use ($fields) {
		return $fields + $existing;
	};
	$elements = static function ($html) use ($action, $trap, $args) {
		$name = 'smart_contact_form' === $action ? 'scf_extra' : $trap;
		$hp = '<div hidden><input type="text" name="' . esc_attr($name) . '" tabindex="-1" autocomplete="off"></div>';
		if (($args['plugin_brief'] ?? '') === 'yes') {
			$html = str_replace(['Ссылка на текущий магазин', 'Ссылка на магазин, например https://example.ru'], ['Адрес сайта', 'Адрес сайта (URL)'], $html);
			$hp .= wpds_plugin_brief_fields();
		}
		return $hp . str_replace('WPDS_TASK', esc_attr($args['task_placeholder'] ?? 'Расскажите о задаче'), $html);
	};
	add_filter('wpcf7_autop_or_not', '__return_false');
	add_filter('wpcf7_form_hidden_fields', $hidden);
	add_filter('wpcf7_form_elements', $elements);
	try {
		return $form->form_html(['html_class' => 'wpds-cf7 ' . $classes]);
	} finally {
		remove_filter('wpcf7_form_elements', $elements);
		remove_filter('wpcf7_form_hidden_fields', $hidden);
		remove_filter('wpcf7_autop_or_not', '__return_false');
	}
}

// CF7 runs its own field validation first. Never choose a guard from a posted field.
add_action('wpcf7_before_send_mail', function ($form, &$abort, $submission) {
	$key = array_search((int) $form->id(), get_option('wpds_cf7_ids', []), true);
	if ($abort || false === $key) {
		return;
	}
	$action = wpds_cf7_profiles()[$key][1];
	$post = $_POST;
	$post['name'] = $post['lead_name'] ?? '';
	$post['comment'] = $post['lead_comment'] ?? '';
	if ('case' === $key) {
		$post['contact_type'] = 'phone';
	}
	$GLOBALS['wpds_cf7_validating'] = $submission;
	try {
		wpds_form_guard($action, $post);
		$p = wp_unslash($post);
		$name = sanitize_text_field($p['name']);
		$contact = sanitize_text_field($p['contact'] ?? '');
		$task = sanitize_textarea_field($p['task'] ?? '');
		$mail = $form->prop('mail');
		switch ($key) {
			case 'case':
			case 'smart':
				if ('case' === $key) {
					$mail['body'] .= "\n[task]";
				}
				if (!$name || mb_strlen($task) < 20) {
					wpds_form_reject('required_text', 'Укажите имя и опишите задачу минимум в 20 символах.');
				}
				if (!empty($p['plugin_plan'])) {
					$mail['body'] .= "\nТариф: [plugin_plan]";
				}
				if (!empty($p['plugin_url'])) {
					$mail['body'] .= "\nТекущий плагин: [plugin_url]";
				}
				$fields = [$name, $contact, $task, $p['site_url'] ?? ''];
				break;
			case 'bottom':
				$fields = [$p['phone'], $p['website'] ?? '', $task];
				break;
			case 'article':
				$message = sanitize_textarea_field($p['message'] ?? '');
				if (mb_strlen($contact) > 120 || mb_strlen($message) < 5) {
					wpds_form_reject('post_fields', 'Проверьте контакт и описание задачи.');
				}
				$fields = [$name, $contact, $message];
				break;
			case 'plugin':
				$id = absint($p['product_id'] ?? 0);
				if (!$id || get_post_type($id) !== 'product' || get_post_status($id) !== 'publish') {
					wpds_form_reject('product', 'Проверьте доступность плагина.');
				}
				$mail['body'] .= "\nПлагин: " . get_the_title($id) . "\n" . get_permalink($id);
				$fields = [$id, '', $contact, is_email($contact) ?: '', $p['website'] ?? '', $p['comment']];
				break;
			case 'calculator':
				[$fields, $to, , , $details] = wpds_home_calculator_details($post);
				$mail['recipient'] = implode(', ', $to);
				$mail['body'] .= "\n" . $details;
				break;
			case 'notify':
				if (!is_email($p['email'] ?? '')) {
					wpds_form_reject('email', 'Проверьте email.');
				}
				$fields = [$p['email']];
				break;
		}
		$form->set_properties(['mail' => $mail]);
		$GLOBALS['wpds_cf7_reservation'][$form->id()] = wpds_form_reserve_lead($fields);
	} catch (WPDS_CF7_Rejection $error) {
		$abort = true;
		$submission->set_response($error->getMessage());
	} finally {
		unset($GLOBALS['wpds_cf7_validating']);
	}
}, 100, 3);

function wpds_cf7_finish($form, $sent) {
	$id = $form->id();
	$reservation = $GLOBALS['wpds_cf7_reservation'][$id] ?? null;
	if ($reservation) {
		unset($GLOBALS['wpds_cf7_reservation'][$id]);
		wpds_lead_status($sent ? 'sent' : 'mail_error');
		if ($sent) {
			WPCF7_Submission::get_instance()->add_result_props(['lead_id' => wp_generate_uuid4()]);
		} else {
			delete_transient($reservation);
		}
	}
}
add_action('wpcf7_mail_sent', static function ($form) { wpds_cf7_finish($form, true); });
add_action('wpcf7_mail_failed', static function ($form) { wpds_cf7_finish($form, false); });

// Flamingo otherwise persists every non-underscored POST field, including security tokens.
add_filter('wpcf7_flamingo_inbound_message_parameters', static function ($args) {
	$form = WPCF7_Submission::get_instance()->get_contact_form();
	if (in_array((int) $form->id(), get_option('wpds_cf7_ids', []), true)) {
		foreach (['nonce', 'post_cta_nonce', 'g-recaptcha-response', 'lead_key', 'lead_revision', 'wpds_profile'] as $name) {
			unset($args['fields'][$name]);
		}
	}
	return $args;
});
