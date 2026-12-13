<?php
/**
 * Template Name: Каталог плагинов
 */
defined('ABSPATH') || exit;

get_header();

$plugins_query = new WP_Query([
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
	'tax_query'      => function_exists('WC') && WC()->query ? WC()->query->get_tax_query() : [],
]);
?>

<main class="pluginLanding pluginCatalog">
	<div class="pluginLanding__container">
		<header class="pluginCatalog__hero">
			<h1>Плагины для WordPress, WooCommerce и HivePress</h1>
			<p>Готовые решения для скидок, оформления заказа, доставки и управления контентом. Выберите плагин по задаче и посмотрите, как он работает.</p>
		</header>

		<?php if (function_exists('wc_get_product') && $plugins_query->have_posts()) : ?>
			<div class="pluginCatalog__grid">
				<?php while ($plugins_query->have_posts()) : $plugins_query->the_post();
					$item = wc_get_product(get_the_ID());
					if (!$item || !$item->is_visible()) {
						continue;
					}
					$summary = wp_trim_words(wpds_plugin_summary($item), 24, '…');
					$price_html = $item->get_price_html();
					?>
					<article class="pluginCatalog__card">
						<?php if ($item->get_image_id()) : ?>
							<a class="pluginCatalog__image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
								<?php echo wp_get_attachment_image($item->get_image_id(), 'medium_large', false, ['loading' => 'lazy', 'alt' => '']); ?>
							</a>
						<?php endif; ?>
						<div class="pluginCatalog__body">
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ($summary) : ?><p><?php echo esc_html($summary); ?></p><?php endif; ?>
							<div class="pluginCatalog__footer">
								<?php if ($price_html !== '') : ?><div class="pluginPrice"><?php echo wp_kses_post($price_html); ?></div><?php endif; ?>
								<a class="pluginTextLink" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr('Подробнее: ' . get_the_title()); ?>">Подробнее <span aria-hidden="true">→</span></a>
							</div>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p>Плагины пока не опубликованы.</p>
		<?php endif; ?>
		<section class="pluginFinalCta pluginCatalog__request" aria-labelledby="plugin-custom-title">
			<div>
				<h2 id="plugin-custom-title">Нужно решение под ваши правила?</h2>
				<p>Доработаю готовый плагин или разработаю новый для вашего сайта.</p>
			</div>
			<a class="pluginButton" href="<?php echo esc_url(home_url('/services/razrabotka-plaginov-dlya-wordpress/')); ?>">Разработка плагинов на заказ</a>
		</section>
	</div>
</main>

<?php get_footer(); ?>
