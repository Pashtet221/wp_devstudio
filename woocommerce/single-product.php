<?php
/**
 * Single plugin landing page.
 *
 * WooCommerce remains the source of the URL, content, media, price and schema,
 * while the conversion action is a consultation request instead of checkout.
 *
 * @package WPDevStudio
 */

defined('ABSPATH') || exit;

global $product;

if (!$product instanceof WC_Product) {
	$product = wc_get_product(get_the_ID());
}

if (!$product) {
	return;
}

$product_id    = $product->get_id();
$product_name  = $product->get_name();
$summary       = wpds_plugin_summary($product);
$description   = get_post_field('post_content', $product_id);
$delivery_time = function_exists('get_field') ? trim((string) get_field('delivery_time', $product_id)) : '';
$demo_url      = function_exists('get_field') ? trim((string) get_field('demo_url', $product_id)) : '';
$requirements  = function_exists('get_field') ? (string) get_field('chto_nuzhno_dlya_zakaza', $product_id) : '';
$price_html    = $product->get_price_html();
$image_ids     = array_values(array_unique(array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids()))));

$attributes = [];
foreach ($product->get_attributes() as $attribute) {
	if (!$attribute instanceof WC_Product_Attribute || !$attribute->get_visible()) {
		continue;
	}
	$values = wc_get_product_terms($product_id, $attribute->get_name(), ['fields' => 'names']);
	if (!$attribute->is_taxonomy()) {
		$values = $attribute->get_options();
	}
	if ($values) {
		$attributes[] = [
			'label'  => wc_attribute_label($attribute->get_name()),
			'values' => implode(', ', $values),
		];
	}
}

get_header('shop');
do_action('woocommerce_before_single_product');
?>

<main class="pluginLanding" id="product-<?php echo esc_attr($product_id); ?>">
	<div class="pluginLanding__container">
		<?php if (function_exists('woocommerce_breadcrumb')) : ?>
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<?php woocommerce_breadcrumb(['delimiter' => '<span>→</span>', 'wrap_before' => '', 'wrap_after' => '']); ?>
			</nav>
		<?php endif; ?>

		<section class="pluginHero<?php echo $image_ids ? ' pluginHero--with-gallery' : ''; ?>" aria-labelledby="plugin-title">
			<div class="pluginHero__copy">
				<h1 id="plugin-title"><?php echo esc_html($product_name); ?></h1>
				<?php if ($summary) : ?><p class="pluginHero__lead"><?php echo esc_html($summary); ?></p><?php endif; ?>
				<?php if ($price_html !== '') : ?><div class="pluginPrice"><?php echo wp_kses_post($price_html); ?></div><?php endif; ?>
				<?php if ($delivery_time) : ?><p class="pluginHero__term">Срок подключения: <?php echo esc_html($delivery_time); ?></p><?php endif; ?>
				<div class="pluginActions">
					<a class="pluginButton" href="#plugin-request"><?php echo $price_html !== '' ? 'Обсудить подключение' : 'Запросить стоимость'; ?></a>
					<?php if ($demo_url) : ?><a class="pluginTextLink" href="<?php echo esc_url($demo_url); ?>" target="_blank" rel="noopener noreferrer">Открыть демо <span aria-hidden="true">↗</span></a><?php endif; ?>
				</div>
			</div>

			<?php if ($image_ids) : ?>
			<div class="pluginGallery" data-plugin-gallery>
				<div class="pluginGallery__stage">
						<?php foreach ($image_ids as $index => $image_id) : ?>
							<?php echo wp_get_attachment_image($image_id, 'full', false, [
								'class'   => 'pluginGallery__image' . (0 === $index ? ' is-active' : ''),
								'loading' => 0 === $index ? 'eager' : 'lazy',
								'data-plugin-slide' => $index,
							]); ?>
						<?php endforeach; ?>

				</div>
				<?php if (count($image_ids) > 1) : ?>
					<div class="pluginGallery__thumbs" aria-label="Галерея плагина">
						<?php foreach ($image_ids as $index => $image_id) : ?>
							<button class="pluginGallery__thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" data-plugin-thumb="<?php echo esc_attr($index); ?>" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-label="Показать изображение <?php echo esc_attr($index + 1); ?>">
								<?php echo wp_get_attachment_image($image_id, 'thumbnail'); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php endif; ?>
		</section>

		<div class="pluginContent">
			<?php if (trim($description) !== '') : ?>
				<section class="pluginSection" aria-labelledby="plugin-benefits">
					<h2 id="plugin-benefits">Какую задачу решает плагин</h2>
					<div class="pluginProse"><?php echo wp_kses_post(apply_filters('the_content', $description)); ?></div>
				</section>
			<?php endif; ?>

			<section class="pluginSection pluginCompatibility">
				<h2>Совместимость и требования</h2>
				<div class="pluginCompatibility__grid">
					<div><span>Платформа</span><strong>WordPress</strong></div>
					<?php foreach ($attributes as $attribute) : ?><div><span><?php echo esc_html($attribute['label']); ?></span><strong><?php echo esc_html($attribute['values']); ?></strong></div><?php endforeach; ?>
				</div>
				<?php if ($requirements) : ?><div class="pluginProse pluginCompatibility__note"><?php echo wp_kses_post(apply_filters('the_content', $requirements)); ?></div><?php endif; ?>
			</section>

			<?php if (function_exists('have_rows') && have_rows('faq', $product_id)) : ?>
				<section class="pluginSection"><h2>Частые вопросы</h2><div class="pluginFaq">
					<?php while (have_rows('faq', $product_id)) : the_row(); $question = get_sub_field('vopros'); $answer = get_sub_field('otvet'); if (!$question) { continue; } ?>
						<details><summary><?php echo esc_html($question); ?><span>+</span></summary><div class="pluginProse"><?php echo wp_kses_post(apply_filters('the_content', $answer)); ?></div></details>
					<?php endwhile; ?>
				</div></section>
			<?php endif; ?>

		</div>

		<section class="pluginFinalCta" id="plugin-request" aria-labelledby="plugin-request-title">
			<div>
				<h2 id="plugin-request-title">Подойдёт ли плагин вашему сайту?</h2>
				<p>Оставьте контакт. Если добавите адрес сайта и опишете задачу, я смогу точнее оценить совместимость, установку и стоимость.</p>
				<?php $telegram = add_query_arg('text', rawurlencode('Здравствуйте! Интересует плагин «' . $product_name . '».'), 'https://t.me/+79250404189'); ?>
				<a class="pluginTextLink" href="<?php echo esc_url($telegram); ?>">Написать в Telegram</a>
			</div>
			<form class="pluginOrderForm" data-plugin-order-form method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
				<input type="hidden" name="action" value="wpds_plugin_request">
				<input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('wpds_plugin_request')); ?>">
				<input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
				<label>Телефон, Telegram или email <input type="text" name="contact" minlength="3" maxlength="160" required></label>
				<label>Адрес сайта <span>необязательно</span><input type="url" name="website" maxlength="2048" placeholder="https://"></label>
				<label>Что хотите настроить? <span>необязательно</span><textarea name="comment" rows="3" maxlength="3000"></textarea></label>
				<label class="pluginOrderForm__trap" aria-hidden="true">Компания <input type="text" name="company" tabindex="-1" autocomplete="off"></label>
				<button class="pluginButton" type="submit">Отправить заявку</button>
				<p class="pluginOrderForm__privacy">Отправляя заявку, вы принимаете <a href="<?php echo esc_url(home_url('/privacy/')); ?>">политику конфиденциальности</a>.</p>
				<div class="pluginOrderForm__status" role="status" aria-live="polite"></div>
			</form>
		</section>

		<?php $related_ids = wc_get_related_products($product_id, 4); if ($related_ids) : ?>
			<section class="pluginSection"><h2>Другие готовые решения</h2><div class="pluginRelated">
				<?php foreach ($related_ids as $related_id) : $related = wc_get_product($related_id); if (!$related) { continue; } ?>
					<a href="<?php echo esc_url(get_permalink($related_id)); ?>"><h3><?php echo esc_html($related->get_name()); ?></h3></a>
				<?php endforeach; ?>
			</div></section>
		<?php endif; ?>
		<a class="pluginTextLink" href="<?php echo esc_url(home_url('/plugins/')); ?>">Все плагины</a>
	</div>
</main>

<?php
do_action('woocommerce_after_single_product');
get_footer('shop');
