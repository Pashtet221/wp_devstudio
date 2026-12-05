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
$estimate = 'Для базового магазина ориентир — 10–14 дней. Сложные интеграции, большой каталог и индивидуальный дизайн оцениваем после аудита.';
$intro = 'Перенесём ваш магазин с OpenCart на WooCommerce. Старый сайт продолжит принимать заказы, пока готовится новая версия.';
$telegram_url = add_query_arg('text', 'Здравствуйте! Хочу получить расчёт и план переноса магазина с OpenCart на WooCommerce. Ссылка на магазин: ', 'https://t.me/+79250404189');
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

$selected_cases = function_exists('get_field') ? get_field('service_related_cases', get_queried_object_id(), false) : [];
$case_ids = array_values(array_filter(array_map('absint', (array) $selected_cases)));
$case_query = [
	'post_type'      => 'case',
	'post_status'    => 'publish',
	'posts_per_page' => 2,
];

if ($case_ids) {
	$case_query['post__in'] = $case_ids;
	$case_query['orderby'] = 'post__in';
} else {
	$case_query['post_name__in'] = [
		'redizajn-internet-magazina-gelikon-s-perenosom-s-opencart-na-woocommerce',
		'by-home-perenos-mebelnogo-magazina-s-opencart',
	];
	$case_query['orderby'] = 'post_name__in';
}

$cases = get_posts($case_query);

$steps = [
	['Аудит и план', 'Проверяем выгрузку, модули, интеграции и важные страницы. Согласуем смету, сроки и критерии приёмки.'],
	['Резервная копия и пробный перенос', 'Сохраняем файлы и базу OpenCart. Импортируем данные на закрытый стенд и сверяем выборку товаров, остатки и связи между записями.'],
	['Настройка WooCommerce и запуск', 'Проверяем покупку, оплату, доставку и письма. Переносим последние изменения в согласованное окно, проверяем SSL, редиректы и карту сайта. Заранее готовим план возврата на прежнюю версию.'],
];

$deliverables = [
	['Каталог и карточки', 'Категории, товары, артикулы, цены, остатки, стандартные атрибуты и изображения из доступной выгрузки.'],
	['Готовая витрина WooCommerce', 'Каталог, корзина и оформление заказа. Проверяем путь покупателя на компьютере и телефоне.'],
	['Карта адресов', 'Список важных URL, перенесённые SEO-данные и 301-редиректы для изменившихся адресов.'],
	['Что считаем отдельно', $faq[1][1]],
];

get_header();
?>

<main class="wpds-migration">
	<section class="wpds-migration__hero" aria-labelledby="opencart-title">
		<div class="wpds-migration__wrap wpds-migration__grid wpds-migration__hero-grid">
			<div>
				<h1 id="opencart-title"><?php the_title(); ?></h1>
				<p><?php echo esc_html($intro); ?></p>
				<p><strong><?php echo esc_html($price_label); ?> · 10–14 дней для базового магазина</strong></p>
				<ul class="wpds-migration__hero-benefits">
					<li>Работы на закрытом тестовом сайте</li>
					<li>Сохранение важных URL или настройка 301-редиректов</li>
				</ul>
				<a class="wpds-migration__telegram" href="<?php echo esc_url($telegram_url); ?>">Написать в Telegram</a>
			</div>
			<div class="wpds-migration__form wpds-migration__lead-form" id="opencart-request" aria-labelledby="opencart-request-title" role="region">
				<h2 id="opencart-request-title">Получите расчёт переезда</h2>
				<?php echo do_shortcode('[smart_contact_form compact="yes"]'); ?>
			</div>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="opencart-process">
		<h2 id="opencart-process">Как проходит переезд</h2>
		<ol class="wpds-migration__grid wpds-migration__grid--three wpds-migration__process">
			<?php foreach ($steps as [$heading, $text]) : ?>
				<li class="wpds-migration__card">
					<h3><?php echo esc_html($heading); ?></h3>
					<p><?php echo esc_html($text); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section class="wpds-migration__section wpds-migration__soft" aria-labelledby="opencart-scope">
		<div class="wpds-migration__wrap">
			<h2 id="opencart-scope">Что вы получите после переноса</h2>
			<div class="wpds-migration__grid">
				<?php foreach ($deliverables as [$heading, $text]) : ?>
					<article class="wpds-migration__card">
						<h3><?php echo esc_html($heading); ?></h3>
						<p><?php echo esc_html($text); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if ($cases) : ?>
		<section class="wpds-migration__section wpds-migration__soft" aria-labelledby="opencart-cases">
			<div class="wpds-migration__wrap">
				<h2 id="opencart-cases">Примеры переезда с OpenCart</h2>
				<div class="wpds-migration__grid">
					<?php foreach ($cases as $case) : ?>
						<article class="wpds-migration__card">
							<h3><a href="<?php echo esc_url(get_permalink($case)); ?>"><?php echo esc_html(get_the_title($case)); ?></a></h3>
							<p><?php echo esc_html(get_the_excerpt($case)); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="opencart-why">
		<h2 id="opencart-why">Почему магазины переходят на WooCommerce</h2>
		<ul class="wpds-migration__benefits">
			<li><strong>Трудно обновлять витрину.</strong> На WooCommerce можно настроить структуру каталога и макеты карточек под ассортимент, а редактирование контента оставить команде магазина.</li>
			<li><strong>Доработки зависят от старых модулей.</strong> Проверяем, какие сценарии нужны сейчас, и подбираем поддерживаемые расширения или реализуем нужную логику отдельно.</li>
		</ul>
	</section>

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

	<section class="wpds-migration__section wpds-migration__request" aria-labelledby="opencart-final-title">
		<div class="wpds-migration__wrap">
			<h2 id="opencart-final-title">Хотите оценить переезд вашего магазина?</h2>
			<p>По ссылке на магазин уточню объём работ, сроки и порядок переключения.</p>
			<a class="wpds-migration__button" href="#opencart-request">Получить расчёт и план переноса</a>
		</div>
	</section>

	<div class="wpds-migration__wrap">
		<?php echo do_shortcode('[gl_related_services_slider]'); ?>
		<?php echo do_shortcode('[gl_related_blog_slider title="Полезные статьи о переезде" button_url="/blog/"]'); ?>
	</div>
</main>

<?php get_footer(); ?>
