<?php
/**
 * Template Name: Услуга — Перенос интернет-магазина с OpenCart на WordPress
 * Template Post Type: service
 */

defined('ABSPATH') || exit;

wp_enqueue_style(
	'wpds-store-migration',
	get_theme_file_uri('assets/css/store-migration.css'),
	[],
	itb_company_asset_version('assets/css/store-migration.css')
);

$price_from = 70000;
$price_label = 'от ' . number_format($price_from, 0, ',', ' ') . ' ₽';
$estimate = 'Ориентир для типового магазина — 2–4 недели. Срок уточняем после проверки каталога, дизайна и интеграций.';
$intro = 'Перенесём каталог, сохраним важные ссылки и проверим оформление заказа на тестовом сайте. Старый магазин продолжит работать, пока готовится новая версия.';
$faq = [
	['Что входит в стоимость ' . $price_label . '?', 'Базовый перенос включает товары, категории, изображения, артикулы, цены, остатки и стандартные атрибуты, если они доступны в выгрузке. Настраиваем каталог, корзину и оформление WooCommerce, переносим доступные SEO-данные и готовим карту редиректов для согласованных страниц.'],
	['Что оценивается отдельно?', 'Отдельно оцениваем перенос клиентов и истории заказов, индивидуальный дизайн, мультиязычность, нестандартные фильтры, обмен с ERP или 1С, а также доработки оплаты, доставки и CRM.'],
	['Будут ли работать модули OpenCart на WooCommerce?', 'Модули OpenCart напрямую не устанавливаются в WordPress. На аудите фиксируем, какую задачу решает каждый модуль. Подбираем совместимое расширение WooCommerce или оцениваем разработку нужной логики.'],
	['Сохранятся ли заказы и аккаунты покупателей?', 'Проверяем доступность данных, согласуем поля и сверяем связи заказов с клиентами после пробного импорта. Если старые пароли несовместимы с WooCommerce, настраиваем восстановление доступа по почте.'],
	['Что будет со старыми ссылками и позициями?', 'Сохраняем важные URL там, где это возможно. Если адрес меняется, настраиваем 301-редирект на соответствующую страницу. После запуска проверяем ответы сервера и индексацию в Яндексе и Google. Во время переобхода позиции могут колебаться.'],
	['Как долго продлится переезд и будет ли простой?', $estimate . ' Работаем на закрытом тестовом сайте. Для финальной синхронизации и переключения согласуем короткое окно, если потребуется временно ограничить приём заказов.'],
];

$page_url = get_permalink(get_queried_object_id());
$schema = [
	'@context' => 'https://schema.org',
	'@graph'   => [
		[
			'@type'       => 'Service',
			'@id'         => $page_url . '#migration-service',
			'url'         => $page_url,
			'name'        => get_the_title(get_queried_object_id()),
			'description' => $intro,
			'provider'    => [
				'@type' => 'Organization',
				'name'  => get_bloginfo('name'),
				'url'   => home_url('/'),
			],
			'offers'      => [
				'@type'              => 'Offer',
				'url'                => $page_url,
				'priceSpecification' => [
					'@type'         => 'PriceSpecification',
					'minPrice'      => $price_from,
					'priceCurrency' => 'RUB',
				],
			],
		],
		[
			'@type'      => 'FAQPage',
			'@id'        => $page_url . '#migration-faq',
			'mainEntity' => array_map(static function (array $item): array {
				return [
					'@type'          => 'Question',
					'name'           => $item[0],
					'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]],
				];
			}, $faq),
		],
	],
];

add_action('wp_head', static function () use ($schema) {
	echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "
";
});

$cases = get_posts([
	'post_type'      => 'case',
	'post_status'    => 'publish',
	'post_name__in'  => [
		'redizajn-internet-magazina-gelikon-s-perenosom-s-opencart-na-woocommerce',
		'by-home-perenos-mebelnogo-magazina-s-opencart',
	],
	'orderby'        => 'post_name__in',
	'posts_per_page' => 2,
]);

if ($cases) {
	wp_enqueue_script(
		'wpds-migration-cases',
		get_theme_file_uri('assets/js/migration-cases.js'),
		[],
		itb_company_asset_version('assets/js/migration-cases.js'),
		true
	);
}

$steps = [
	['Аудит и смета', 'Проверяем каталог, выгрузку, расширения и интеграции. Составляем список данных и карту важных URL. Уточняем цену, сроки и критерии приёмки.'],
	['Резервная копия и тестовый магазин', 'Перед началом сохраняем файлы и базу OpenCart. Разворачиваем WooCommerce на закрытом стенде, выполняем пробный импорт и проверяем категории, карточки, цены, атрибуты и остатки.'],
	['Проверка покупки', 'Тестируем оплату, доставку и письма на компьютере и телефоне. Проверяем согласованные интеграции и сравниваем данные с исходным магазином.'],
	['Переключение и проверка SEO', 'Переносим изменения, появившиеся после пробного импорта, и фиксируем резервную копию перед переключением. Проверяем заказы, SSL, редиректы и карту сайта. Заранее согласуем порядок возврата на прежнюю версию при критической ошибке.'],
];

get_header();
?>

<main class="wpds-migration">
	<section class="wpds-migration__hero" aria-labelledby="opencart-title">
		<div class="wpds-migration__wrap">
			<h1 id="opencart-title"><?php wpds_service_heading('Перенос', ' с OpenCart на ', 'WooCommerce'); ?></h1>
			<p><?php echo esc_html($intro); ?></p>
			<p><strong><?php echo esc_html($price_label); ?> · ориентир 2–4 недели</strong></p>
			<a class="wpds-migration__button" href="#opencart-request">Рассчитать стоимость и сроки</a>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="opencart-scope">
		<h2 id="opencart-scope">Что входит в перенос</h2>
		<div class="wpds-migration__grid">
			<article class="wpds-migration__card">
				<h3>Базовый перенос <?php echo esc_html($price_label); ?></h3>
				<p><?php echo esc_html($faq[0][1]); ?></p>
			</article>
			<article class="wpds-migration__card">
				<h3>Работы, которые оцениваем отдельно</h3>
				<p><?php echo esc_html($faq[1][1]); ?></p>
			</article>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="opencart-process">
		<h2 id="opencart-process">Как проходит безопасный переезд</h2>
		<p><?php echo esc_html($estimate); ?></p>
		<ol class="wpds-migration__steps">
			<?php foreach ($steps as [$heading, $text]) : ?>
				<li>
					<h3><?php echo esc_html($heading); ?></h3>
					<p><?php echo esc_html($text); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php if ($cases) : ?>
		<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="opencart-redesigns">
			<h2 id="opencart-redesigns">Примеры редизайна и переезда с OpenCart</h2>
			<div class="wpds-migration__grid">
				<?php foreach ($cases as $case) :
					$dialog_id = 'opencart-case-' . $case->ID;
					$case_title = get_the_title($case);
					$case_content = get_the_content(null, false, $case);
					$case_html = has_blocks($case_content) ? do_blocks($case_content) : wpautop($case_content);
					$media = new WP_HTML_Tag_Processor($case_html);
					while ($media->next_tag()) {
						if ($media->get_tag() === 'VIDEO') {
							$media->set_attribute('preload', 'none');
							$media->remove_attribute('autoplay');
						}
					}
					?>
					<a class="wpds-migration__card wpds-migration__case-card" href="<?php echo esc_url(get_permalink($case)); ?>" data-migration-case="<?php echo esc_attr($dialog_id); ?>">
						<?php echo get_the_post_thumbnail($case, 'medium_large', ['loading' => 'lazy', 'alt' => '']); ?>
						<h3><?php echo esc_html($case_title); ?></h3>
						<p><?php echo esc_html(get_the_excerpt($case)); ?></p>
						<span class="wpds-migration__case-action">Смотреть проект <span aria-hidden="true">→</span></span>
					</a>

					<dialog class="wpds-migration__case-dialog" id="<?php echo esc_attr($dialog_id); ?>" aria-labelledby="<?php echo esc_attr($dialog_id . '-title'); ?>">
						<header class="wpds-migration__case-header">
							<h2 id="<?php echo esc_attr($dialog_id . '-title'); ?>"><?php echo esc_html($case_title); ?></h2>
							<form method="dialog">
								<button type="submit" class="wpds-migration__case-close" aria-label="Закрыть" autofocus>×</button>
							</form>
						</header>
						<div class="wpds-migration__case-body"></div>
						<template><?php echo wp_kses_post($media->get_updated_html()); ?></template>
					</dialog>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="wpds-migration__section wpds-migration__soft" id="service-faq" aria-labelledby="opencart-faq">
		<div class="wpds-migration__wrap">
			<h2 id="opencart-faq">Частые вопросы</h2>
			<div class="wpds-migration__faq">
				<?php foreach ($faq as [$question, $answer]) : ?>
					<details>
						<summary><?php echo esc_html($question); ?></summary>
						<p><?php echo esc_html($answer); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__request" id="opencart-request" aria-labelledby="opencart-request-title">
		<div class="wpds-migration__wrap wpds-migration__grid">
			<div>
				<h2 id="opencart-request-title">Рассчитаем перенос вашего магазина</h2>
				<p>Оставьте ссылку на OpenCart и опишите, что важно сохранить. Подготовлю предварительную оценку стоимости и сроков.</p>
				<a href="<?php echo esc_url(wpds_telegram_url()); ?>">Написать в Telegram</a>
			</div>
			<div class="wpds-migration__form">
				<?php echo do_shortcode('[smart_contact_form show_site_url="yes" task_placeholder="Например, нужно перенести каталог, заказы и обмен с 1С."]'); ?>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
