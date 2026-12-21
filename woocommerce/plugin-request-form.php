<?php
defined("ABSPATH") || exit;
$product_id = $args["product_id"];
?>
<?php if ($cf7 = wpds_cf7_render('plugin', ['product_id' => $product_id])) : echo $cf7; else : ?>
<form class="pluginOrderForm" data-plugin-order-form method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
	<input type="hidden" name="action" value="wpds_plugin_request">
	<input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('wpds_plugin_request')); ?>">
	<input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
	<label>Телефон, Telegram или email <input type="text" name="contact" minlength="3" maxlength="160" required></label>
	<label>Адрес сайта <span>необязательно</span><input type="url" name="website" maxlength="2048" placeholder="https://"></label>
	<label>Что хотите настроить? <span>необязательно</span><textarea name="comment" rows="3" maxlength="3000"></textarea></label>
	<div hidden><input type="text" name="company" tabindex="-1" autocomplete="off"></div>
	<button class="pluginButton" type="submit">Отправить заявку</button>
	<p class="pluginOrderForm__privacy">Отправляя заявку, вы принимаете <a href="<?php echo esc_url(home_url('/privacy/')); ?>">политику конфиденциальности</a>.</p>
	<div class="pluginOrderForm__status" role="status" aria-live="polite"></div>
</form>
<?php endif; ?>
