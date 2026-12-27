<?php
defined('ABSPATH') || exit;

// Shared by the service page, the brief and the server-side allowlist.
function wpds_plugin_plans() {
	return [
		'Микроплагин' => ['15 000', 'Одна функция', [
			'Например, вывести артикул в письме о заказе.',
			'Одно условие и одно действие на существующем сайте.',
			'Без панели настроек, сложной логики, интеграций и изменений в оформлении заказа.',
		]],
		'Сценарий магазина' => ['45 000', 'WooCommerce', [
			'Например, открыть оплату по счёту только оптовым клиентам.',
			'Правила для ролей, корзины, оплаты или доставки в одном сценарии.',
			'Проверка с вашей темой от корзины до сохранённого заказа.',
		]],
		'Интеграция' => ['70 000', 'Обмен данными', [
			'Например, передать оплаченный заказ из WooCommerce в CRM.',
			'Сопоставление полей и статусов для одной внешней системы.',
			'Журнал ошибок, повторные попытки и защита от дублей.',
		]],
	];
}

function wpds_plugin_brief_fields() {
	ob_start();
	?>
	<label class="plugin-brief-field">Тариф
		<select name="plugin_plan">
			<option value="">Помогите выбрать</option>
			<?php foreach (wpds_plugin_plans() as $title => [$price]) : ?>
				<option value="<?php echo esc_attr($title); ?>"><?php echo esc_html("$title · от $price ₽"); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<label class="plugin-brief-field">Ссылка на текущий плагин (если есть)
		<input type="url" name="plugin_url" placeholder="https://wordpress.org/plugins/…" maxlength="2048">
	</label>
	<?php
	return ob_get_clean();
}
