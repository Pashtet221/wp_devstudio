<?php
/**
 * Template Name: Услуга — Разработка на 1С-Битрикс
 * Template Post Type: page, service
 */

defined('ABSPATH') || exit;

wp_enqueue_style(
	'wpds-bitrix-development',
	get_theme_file_uri('assets/css/bitrix-development.css'),
	[],
	itb_company_asset_version('assets/css/bitrix-development.css')
);

$tasks = [
	['Модули и компоненты', 'Разрабатываю модули, компоненты и обработчики событий. Дорабатываю каталог, фильтры, личный кабинет и оформление заказа.'],
	['Обмен с 1С', 'Настраиваю обмен товарами, ценами, остатками и заказами. Разбираю ошибки выгрузки, дубли и расхождения между сайтом и 1С.'],
	['Перенос вёрстки', 'Интегрирую готовую адаптивную вёрстку в шаблон Битрикса. Подключаю инфоблоки, каталог, формы и другие динамические данные.'],
	['Ускорение сайта', 'Нахожу причины медленной загрузки в запросах, компонентах и кэше. Замеряю время ответа до и после доработки.'],
];

$prices = [
	['Доработка функционала', 'от 15 000 ₽', 'Один согласованный сценарий, например доработка фильтра или формы.'],
	['Кастомный модуль', 'от 45 000 ₽', 'Отдельный модуль под бизнес-задачу с установкой и проверкой на тестовом сайте.'],
	['Настройка обмена с 1С', 'от 30 000 ₽', 'Базовая синхронизация каталога, цен и остатков.'],
];

$cases = get_posts([
	'post_type'      => 'case',
	'post_status'    => 'publish',
	'posts_per_page' => 6,
	'tax_query'      => [
		'relation' => 'OR',
		[
			'taxonomy' => 'post_tag',
			'field'    => 'slug',
			'terms'    => 'bitrix',
		],
		[
			'taxonomy' => 'post_tag',
			'field'    => 'name',
			'terms'    => 'Битрикс',
		],
	],
]);

get_header();
?>

<main class="wpds-bitrix">
	<section class="wpds-bitrix__hero" aria-labelledby="bitrix-title">
		<div class="wpds-bitrix__wrap">
			<h1 id="bitrix-title">Разработка на 1С-Битрикс</h1>
			<p>Разрабатываю и дорабатываю сайты и интернет-магазины на «1С-Битрикс: Управление сайтом». Подключаю обмен с 1С, внедряю новые функции и разбираюсь в коде, который достался от предыдущих разработчиков.</p>
			<div class="wpds-bitrix__actions">
				<a class="wpds-bitrix__button" href="#bitrix-request">Рассчитать стоимость</a>
				<a href="#bitrix-prices">Посмотреть цены</a>
			</div>
		</div>
	</section>

	<section class="wpds-bitrix__section wpds-bitrix__wrap" aria-labelledby="bitrix-tasks">
		<h2 id="bitrix-tasks">Какие задачи решаю</h2>
		<div class="wpds-bitrix__grid">
			<?php foreach ($tasks as [$title, $description]) : ?>
				<article class="wpds-bitrix__card">
					<h3><?php echo esc_html($title); ?></h3>
					<p><?php echo esc_html($description); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="wpds-bitrix__section wpds-bitrix__band" aria-labelledby="bitrix-standards">
		<div class="wpds-bitrix__wrap">
			<h2 id="bitrix-standards">D7, безопасность и работа с легаси</h2>
			<ul class="wpds-bitrix__standards">
				<li><strong>Ядро D7.</strong> Для нового кода использую API и ORM D7 там, где их поддерживает версия проекта. Кастомный код размещаю в <code>/local</code>, чтобы упростить обновления.</li>
				<li><strong>Стандарты безопасности Битрикса.</strong> Проверяю права доступа, валидирую входные данные, экранирую вывод и проверяю токен сессии в запросах, которые меняют данные.</li>
				<li><strong>Чужой легаси-код.</strong> Сначала разбираю зависимости, старые компоненты и обработчики. Проверяю изменения на тестовой копии по ключевым сценариям сайта.</li>
			</ul>
		</div>
	</section>

	<section class="wpds-bitrix__section wpds-bitrix__wrap" id="bitrix-prices" aria-labelledby="bitrix-prices-title">
		<h2 id="bitrix-prices-title">Ориентиры по стоимости</h2>
		<p>Итоговую оценку даю после знакомства с сайтом, версией Битрикса и объёмом задачи.</p>
		<div class="wpds-bitrix__grid wpds-bitrix__grid--three">
			<?php foreach ($prices as [$title, $price, $description]) : ?>
				<article class="wpds-bitrix__card">
					<h3><?php echo esc_html($title); ?></h3>
					<p class="wpds-bitrix__price"><?php echo esc_html($price); ?></p>
					<p><?php echo esc_html($description); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="wpds-bitrix__section wpds-bitrix__band" aria-labelledby="bitrix-cases">
		<div class="wpds-bitrix__wrap">
			<h2 id="bitrix-cases">Кейсы по 1С-Битрикс</h2>
			<?php if ($cases) : ?>
				<div class="wpds-bitrix__grid wpds-bitrix__grid--three">
					<?php foreach ($cases as $case) : ?>
						<article class="wpds-bitrix__card">
							<?php echo get_the_post_thumbnail($case, 'medium_large'); ?>
							<h3><a href="<?php echo esc_url(get_permalink($case)); ?>"><?php echo esc_html(get_the_title($case)); ?></a></h3>
							<?php $excerpt = wp_trim_words(wp_strip_all_tags(get_the_excerpt($case)), 24); ?>
							<?php if ($excerpt !== '') : ?>
								<p><?php echo esc_html($excerpt); ?></p>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p>Кейсы по 1С-Битрикс пока не опубликованы.</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="wpds-bitrix__section wpds-bitrix__request" id="bitrix-request" aria-labelledby="bitrix-request-title">
		<div class="wpds-bitrix__wrap wpds-bitrix__contact">
			<div>
				<h2 id="bitrix-request-title">Получите оценку задачи</h2>
				<p>Пришлите ссылку на сайт и опишите, что нужно изменить. Укажите версию Битрикса, если она известна. Я предложу состав работ и оценю стоимость.</p>
			</div>
			<div class="wpds-bitrix__form">
				<?php echo do_shortcode('[smart_contact_form task_placeholder="Например, нужно настроить обмен остатками с 1С или ускорить каталог."]'); ?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
