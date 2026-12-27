<?php
// CLI integration of the theme handlers with isolated WordPress, Google and mail doubles.
if (PHP_SAPI !== 'cli') exit;
const ABSPATH = '/tmp/';
const HOUR_IN_SECONDS = 3600;
const DOING_AJAX = true;
const WPDS_RECAPTCHA_SECRET = 'fixture';
class Walker_Nav_Menu {}
function add_action($name, $call) { $GLOBALS['hooks'][$name] = $call; }
function add_shortcode($name, $call) { $GLOBALS["shortcodes"][$name] = $call; }
function add_filter() {}
function remove_action() {}
function remove_filter() {}
function get_stylesheet_directory() { return dirname(__DIR__); }
function wp_salt($name) { return $name; }
function wp_unslash($value) { return $value; }
function apply_filters($name, $value) { return $value; }
function wp_verify_nonce($value, $action) { return $value === $action; }
function wp_json_encode($value) { return json_encode($value); }
function wp_doing_ajax() { return $GLOBALS['ajax']; }
function get_transient($key) { return $GLOBALS['cache'][$key] ?? false; }
function set_transient($key, $value, $ttl) { $GLOBALS['cache'][$key] = $value; return true; }
function delete_transient($key) { unset($GLOBALS['cache'][$key]); }
$wpdb = new class {
	public $prefix = 'test_';
	public $writes = [];
	function suppress_errors($flag=true) { return false; }
	function prepare($sql, ...$args) {
		if (str_starts_with($sql, 'INSERT')) $this->writes[] = $args;
		return $sql;
	}
	function query($sql) { return 1; }
	function get_var($sql) { return 1; }
};
function wp_remote_post($url, $args) {
	if (!$args['body']['response'] || $args['body']['secret'] !== 'fixture') throw new Exception('bad verification request');
	return $GLOBALS['google'];
}
function is_wp_error($r) { return $r === false; }
function wp_remote_retrieve_response_code($r) { return $r['status'] ?? 200; }
function wp_remote_retrieve_body($r) { return json_encode($r); }
function wp_parse_url($url, $part) { return parse_url($url, $part); }
function home_url() { return 'https://wpdevstudio.ru'; }
function is_email($s) { return filter_var($s, FILTER_VALIDATE_EMAIL); }
function esc_url_raw($url) { return filter_var($url, FILTER_SANITIZE_URL); }
function sanitize_email($s) { return trim($s); }
function sanitize_text_field($s) { return trim(strip_tags($s)); }
function sanitize_textarea_field($s) { return sanitize_text_field($s); }
function sanitize_key($s) { return $s; }
function get_option($key) { if ($key === 'wpds_cf7_ids') return ['bottom' => 17]; if ($key === 'wpds_lead_schema') return '1'; return 'test@example.org'; }
function get_bloginfo() { return 'Test'; }
function wp_specialchars_decode($s) { return $s; }
function wp_get_referer() { return ''; }
function current_time() { return 'now'; }
function absint($n) { return abs((int)$n); }
function get_post_type() { return 'product'; }
function get_post_status() { return 'publish'; }
function get_page_template_slug() { return 'template-front-page.php'; }
function get_permalink() { return home_url(); }
function get_the_title() { return 'Product'; }
function number_format_i18n($n) { return (string)$n; }
function esc_html($s) { return $s; }
function wp_mail(...$args) { $GLOBALS['calls']++; return $GLOBALS['deliver']; }
function wp_generate_uuid4() { return 'id'; }
class Reply extends Exception {}
function wp_create_nonce($action) { return $action; }
function nocache_headers() {}
function wp_send_json_success($data) {
	$GLOBALS['response_data'] = $data;
	if (isset($data['fields'])) throw new Reply('prepared');
	if (isset($data['saved'])) throw new Reply('saved');
 throw new Reply(isset($data['lead_id']) ? 'accepted' : 'missing receipt'); }
function wp_send_json_error($data, $status=400) { throw new Reply((string)$status); }
function wp_die($message, $title, $args) { throw new Reply((string)$args['response']); }
require dirname(__DIR__) . '/functions.php';

function signed_age($action) {
	$t = time()-5;
	return $t.'.'.hash_hmac('sha256', $action.'|'.$t, wp_salt('nonce'));
}
function attempt($action, $fields, $expected, $overrides=[], $ip=null, $is_ajax=true) {
	global $hooks, $google, $calls, $ajax;
	static $n = 0;
	$n++;
	$ajax = $is_ajax;
	$_SERVER['REQUEST_METHOD'] = 'POST';
	$_SERVER['REMOTE_ADDR'] = $ip ?: '192.0.2.'.$n;
	$_POST = $fields + ['action'=>$action, 'g-recaptcha-response'=>'token'.$n];
	$google = $overrides === false ? false : $overrides + [
		'success'=>true, 'score'=>0.7, 'action'=>str_replace(['smart_contact_form_submit','ds_bottom_form_send','wpds_contact_submit','wpds_home_calculator_submit'],
			['smart_contact_form','ds_bottom_form','wpds_contact','wpds_home_calculator'], $action),
		'hostname'=>'wpdevstudio.ru', 'challenge_ts'=>gmdate('c')
	];
	$before = $calls;
	try {
		$hooks[($ajax ? 'wp_ajax_nopriv_' : 'admin_post_nopriv_').$action]();
		throw new Exception('No response');
	} catch (Reply $reply) {
		if ($reply->getMessage() !== $expected || $calls-$before !== (int)in_array($expected, ['accepted','500'], true)) {
			throw new Exception("Test $n $action expected $expected got ".$reply->getMessage());
		}
	}
	return $n;
}
$deliver = true;
$calls = 0;
$phone = ['phone'=>'+7 (999) 111-22-33', 'agree'=>'1', 'company'=>''];
$bottom = 'ds_bottom_form_send';
$b = ['nonce'=>'ds_bottom_form_nonce'] + $phone;
$task = 'Разработать проект на WordPress';
$service = wpds_home_calculator_default_services()[0];
$payload = ['serviceKey'=>$service['key'], 'serviceTitle'=>$service['title'], 'options'=>[],
	'basePrice'=>$service['base_price'], 'total'=>$service['base_price']];
$forms = [
	$bottom => $b,
	'wpds_contact_submit'=> $phone + ['_wpds_nonce'=>'wpds_contact_submit','_wpds_time'=>signed_age('wpds_contact')],
	'post_cta_submit'=> ['post_cta_nonce'=>'post_cta_ajax_nonce','pcf_website'=>'','message'=>$task,'contact'=>'@tester'],
	'wpds_plugin_request'=> ['nonce'=>'wpds_plugin_request','company'=>'','contact'=>'user@example.org','product_id'=>'1'],
	'smart_contact_form_submit'=> ['_scf_nonce'=>'smart_contact_form_submit','_scf_time'=>signed_age('smart_contact_form'),
		'name'=>'Иван','task'=>$task,'agree'=>'1','contact_type'=>'email','contact'=>'user@example.org','website'=>''],
	'wpds_home_calculator_submit'=> ['_wpds_calc_nonce'=>'wpds_home_calculator_submit','_wpds_calc_time'=>signed_age('wpds_home_calculator'),
		'company_site'=>'','calc_post_id'=>'1','calc_agree'=>'1','calc_name'=>'Иван','calc_phone'=>$phone['phone'],'calc_task'=>$task,'calc_payload'=>json_encode($payload)],
];
foreach ($forms as $action=>$fields) {
	attempt($action, $fields, 'accepted');
	$fields['g-recaptcha-response'] = '';
	attempt($action, $fields, '400');
	if (isset($hooks['admin_post_nopriv_'.$action])) attempt($action, $fields, '400', [], null, false);
}
foreach ([['success'=>false],['score'=>0.69],['score'=>'1'],['hostname'=>'other.example'],['action'=>'other'],['challenge_ts'=>gmdate('c',time()-125)]] as $bad) {
	attempt($bottom, $b, '400', $bad);
}
attempt($bottom, $b, '503', false);
attempt($bottom, $b, '503', ['status'=>503]);
attempt($bottom, ['company'=>'bot']+$b, '400');
attempt($bottom, ['phone'=>[]]+$b, '400');
attempt($bottom, ['phone'=>'......']+$b, '422');
attempt($bottom, ['agree'=>'0']+$b, '422');
attempt($bottom, ['g-recaptcha-response'=>'token1','task'=>'different']+$b, '400');
attempt($bottom, $b, '409');
attempt($bottom, ['nonce'=>'wrong']+$b, '400');
attempt($bottom, ['website'=>'ftp://example.org']+$b, '422');
$calc = 'wpds_home_calculator_submit';
$store = array_column(wpds_home_calculator_get_content(1)['services'], null, 'key')['online-store'];
$store_options = array_column($store['options'], null, 'title');
$store_payload = [
	'serviceKey' => 'online-store', 'serviceTitle' => $store['title'], 'basePrice' => 120000,
	'options' => [$store_options['Импорт товаров из CSV или Excel'], $store_options['Интеграция СДЭК']], 'total' => 155000,
];
[, , , $message, $details] = wpds_home_calculator_details(['calc_payload'=>json_encode($store_payload)] + $forms[$calc]);
foreach ([$message, $details] as $body) {
	if (!str_contains($body, 'Базовая стоимость: 120000 ₽') || !str_contains($body, 'Итого: 155000 ₽')
		|| !str_contains($body, 'Загрузка тестовых товаров')) {
		throw new Exception('Incorrect online-store estimate');
	}
}
$store_payload['basePrice'] = 90000;
$store_payload['total'] = 125000;
attempt($calc, ['calc_payload'=>json_encode($store_payload)]+$forms[$calc], '400');
attempt($calc, ['calc_payload'=>'{}']+$forms[$calc], '400');
$payload['total']++;
attempt($calc, ['calc_payload'=>json_encode($payload)]+$forms[$calc], '400');
$smart = 'smart_contact_form_submit';
attempt($smart, ['plugin_plan'=>'unknown']+$forms[$smart], '422');
attempt($smart, ['plugin_url'=>'javascript:alert(1)']+$forms[$smart], '422');
attempt($smart, ['plugin_url'=>'https://user:pass@example.org/']+$forms[$smart], '422');
attempt($smart, ['plugin_plan'=>'Интеграция','plugin_url'=>'https://example.org/plugin/','task'=>'Нужно передать оплаченный заказ в CRM']+$forms[$smart], 'accepted');
attempt($smart, ['_scf_time'=>'']+$forms[$smart], '400');
attempt($smart, ['contact'=>'not-email']+$forms[$smart], '422');
attempt($smart, ['contact_type'=>'phone','contact'=>$phone['phone']]+$forms[$smart], 'accepted');
$deliver = false;
attempt($bottom, ['task'=>'retry']+$b, '500');
$deliver = true;
attempt($bottom, ['task'=>'retry']+$b, 'accepted');
foreach (array_slice($forms,0,4,true) as $action=>$fields) {
	$n = attempt($action, ['g-recaptcha-response'=>'']+$fields, $action==='wpds_plugin_request'?'429':'400', [], '203.0.113.1');
}
$states = array_column($wpdb->writes, 5);
foreach (['sent', 'mail_error', 'rejected', 'checking'] as $state) {
	if (!in_array($state, $states, true)) throw new Exception("Missing state $state");
}
if (count(array_keys($states, 'sent', true)) !== $calls-1) throw new Exception('Unexpected mail status');
echo "PASS $n handler requests\n";

function inbox_request($fields, $expected) {
	global $hooks, $ajax;
	$ajax = true;
	$_POST = $fields;
	try {
		$hooks['wp_ajax_nopriv_' . $fields['action']]();
		throw new Exception('No inbox response');
	} catch (Reply $reply) {
		if ($reply->getMessage() !== $expected) throw $reply;
	}
}
$before = $calls;
$_SERVER['REMOTE_ADDR'] = '192.0.2.201';
$draft = [
	'action'=>'wpds_lead_save', 'lead_form'=>'smart_contact_form', 'lead_key'=>str_repeat('f',64),
	'lead_revision'=>'1', 'lead_path'=>'/services/example/?etext=redacted#form',
	'_scf_nonce'=>$smart, 'scf_extra'=>'', 'name'=>'Иван', 'agree'=>'1', 'contact'=>'user@example.org',
	'g-recaptcha-response'=>'do-not-store',
];
inbox_request(['agree'=>'0']+$draft, '403');
inbox_request(['scf_extra'=>'bot']+$draft, '403');
inbox_request(['_scf_nonce'=>'expired']+$draft, '403');
inbox_request($draft, 'saved');
$row = end($wpdb->writes);
if ($row[3] !== '/services/example/' || $row[5] !== 'draft' || $calls !== $before
	|| array_keys(json_decode($row[4], true)) !== ['name','contact']) throw new Exception('Invalid draft');
inbox_request(['action'=>'wpds_lead_prepare', '_scf_time'=>'expired']+$draft, 'prepared');
if (wpds_form_time_token_age($response_data['fields']['_scf_time'], 'smart_contact_form') === false
	|| $response_data['delay'] !== 3) throw new Exception('Invalid clock refresh');
echo "PASS consent, draft, source, field isolation, cached form refresh\n";

// CF7 must choose its guard by the actual form ID, even on a direct REST submission.
$cf7 = new class {
	function id() { return 17; }
	function prop($key) { return []; }
	function set_properties($props) {}
};
$submission = new class {
	public $message = '';
	function set_response($message) { $this->message = $message; }
};
$_SERVER['REQUEST_METHOD'] = 'POST';
$google = ['success'=>true, 'score'=>0.9, 'action'=>'ds_bottom_form', 'hostname'=>'wpdevstudio.ru', 'challenge_ts'=>gmdate('c')];
$before = $calls;
foreach (['missing', 'forged', 'accepted', 'duplicate', 'retry'] as $i => $scenario) {
	$_SERVER['REMOTE_ADDR'] = '198.51.100.' . ($i + 1);
	$_POST = ['phone'=>'+79992220011', 'wpds_profile'=>'wpds_notify'] + $b;
	if ('missing' !== $scenario) $_POST['g-recaptcha-response'] = 'cf7-' . $i;
	$google['action'] = 'forged' === $scenario ? 'wpds_notify' : 'ds_bottom_form';
	$abort = false;
	$submission->message = '';
	$hooks['wpcf7_before_send_mail']($cf7, $abort, $submission);
	if ($abort !== in_array($scenario, ['missing', 'forged', 'duplicate'], true)
		|| $abort !== ('' !== $submission->message) || $before !== $calls) {
		throw new Exception('CF7 submission: ' . $scenario);
	}
	if ('duplicate' === $scenario) $hooks['wpcf7_mail_failed']($cf7);
}
echo "PASS CF7 direct requests, trusted profile, duplicate prevention, retry and single transport\n";

$submission = new class {
	public $props = [];
	function set_response($message) {}
	function add_result_props($props) { $this->props = $props; }
};
foreach ([
	['google_timeout_or_duplicate', ['success'=>false, 'error-codes'=>['timeout-or-duplicate']], true],
	['expired_token', ['challenge_ts'=>gmdate('c', time()-125)], true],
	['invalid_challenge_time', ['challenge_ts'=>'bad'], false],
	['score', ['score'=>0.1], false],
] as $i => [$reason, $override, $retry]) {
	$_SERVER['REMOTE_ADDR'] = '192.0.2.' . ($i+200);
	$_POST = ['g-recaptcha-response'=>'expiry-'.$i] + $b;
	$google = $override + ['success'=>true,'score'=>0.9,'action'=>'ds_bottom_form','hostname'=>'wpdevstudio.ru','challenge_ts'=>gmdate('c')];
	$abort = false;
	$submission->props = [];
	$hooks['wpcf7_before_send_mail']($cf7, $abort, $submission);
	if (!$abort || ($submission->props['retry_token'] ?? false) !== $retry
		|| !get_transient('wpds_log_'.$reason) || $before !== $calls) {
		throw new Exception('CF7 retry policy: '.$reason);
	}
}
echo "PASS CF7 expiry reasons and pre-mail retry policy\n";
