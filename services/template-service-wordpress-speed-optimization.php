<?php
/*
Template Name: Услуга — Оптимизация скорости WordPress
Template Post Type: service
*/
defined('ABSPATH') || exit;

require_once __DIR__ . '/service-template-renderer.php';
add_action('wp_head', static function () {
	// Decorative line icons for this template only.
	$icons = [
		'.wpds-service-lite__plans h3' => 'M18 10a8 8 0 1 1-16 0 8 8 0 1 1 16 0M16 16l6 6M7 11l2-3 2 4 2-3',
		'.wpds-service-lite__plans .wpds-service-lite__card:last-child h3' => 'M3 19a10 10 0 1 1 18 0H3M12 15l5-6M6 13h1M12 8v1',
		'.wpds-service-lite__grid h2' => 'M3 6l2 2 4-5M12 6h9M3 16l2 2 4-5M12 16h9',
		'.wpds-service-lite__grid .wpds-service-lite__card:last-child h2' => 'M9 5H5v16h14V5h-4M9 3h6v4H9zM8 14l3 3 5-6',
		'.wpds-service-lite__section.wpds-service-lite__card h2' => 'M2 3h3l3 12h11l3-9H6M10 20a1 1 0 1 1-2 0 1 1 0 1 1 2 0M20 20a1 1 0 1 1-2 0 1 1 0 1 1 2 0',
		'dt' => 'M2 12h5l3-9 4 18 3-9h5',
		'div:nth-child(2) > dt' => 'M3 3v18h18M8 16v-5m5 5V5m5 11V8',
		'div:nth-child(3) > dt' => 'M2 7l10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5',
		'.wpds-service-lite__section.wpds-service-lite__card:last-child h2' => 'M2 10l20-8-8 20-3-9zM11 13L22 2',
	];
	?>
	<style>
		<?php foreach ($icons as $selector => $path) : ?>
		.wpds-service-lite--plans <?php echo $selector; ?>::before {
			background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='<?php echo rawurlencode($path); ?>'/%3E%3C/svg%3E");
		}
		<?php endforeach; ?>
		.wpds-service-lite--plans :is(.wpds-service-lite__card h2, h3, dt) {
			display: flex;
			align-items: center;
			gap: 12px;
			line-height: 1.3;
		}
		.wpds-service-lite--plans :is(.wpds-service-lite__card h2, h3, dt)::before {
			content: "";
			flex: 0 0 40px;
			height: 40px;
			border-radius: 12px;
			background-color: #e6f7ed;
			background-position: center;
			background-repeat: no-repeat;
			background-size: 23px;
		}
		.wpds-service-lite--plans .wpds-service-lite__section { margin-top: clamp(32px, 4vw, 56px); }
		.wpds-service-lite--plans .wpds-service-lite__grid { gap: clamp(20px, 2vw, 32px); }
		.wpds-service-lite--plans .wpds-service-lite__card { padding: clamp(20px, 3vw, 40px); }
		.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3) { margin-bottom: 22px; }
		.wpds-service-lite--plans .wpds-service-lite__list { gap: 20px; }
		.wpds-service-lite--plans .wpds-service-lite__steps li { line-height: 1.7; padding-left: 6px; }
		.wpds-service-lite--plans .wpds-service-lite__steps li + li { margin-top: 20px; }
		.wpds-service-lite--plans .wpds-service-lite__details {
			display: grid;
			grid-template-columns: repeat(3,minmax(0,1fr));
			gap: 20px;
			margin: 32px 0;
		}
		.wpds-service-lite--plans .wpds-service-lite__details > div { background: #f6faf8; border-radius: 18px; padding: 22px; }
		.wpds-service-lite--plans .wpds-service-lite__details dt { margin: 0 0 16px; }
		@media (max-width: 960px) {
			.wpds-service-lite--plans .wpds-service-lite__details { grid-template-columns: 1fr; }
		}
		@media (max-width: 540px) {
			.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3) { font-size: 21px; flex-direction: column; align-items: flex-start; }
			.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3)::before { width: 40px; }
			.wpds-service-lite--plans .wpds-service-lite__details > div { padding: 16px; }
		}
	</style>
	<?php
});


wpds_render_service_template([
	'title' => 'Оптимизация скорости WordPress',
	'badge' => 'WordPress и WooCommerce',
	'subtitle' => 'Помогу ускорить загрузку страниц на смартфонах, работу фильтров и оформление заказа. Найду, где возникает задержка, и покажу разницу на тех же страницах до и после оптимизации.',
	'price' => 'от 25 000 ₽',
	'cta' => 'Ускорить сайт',
	'plans_heading' => 'Аудит или ускорение под ключ?',
	'plans' => [
		[
			'title' => 'Аудит скорости',
			'price' => 'По оценке',
			'text' => 'Если у вас есть разработчик, я подготовлю для него отчёт с замерами и списком исправлений в порядке приоритета. Внедрение в аудит не входит.',
		],
		[
			'title' => 'Ускорение под ключ',
			'price' => 'от 25 000 ₽',
			'text' => 'Проведу аудит, согласую с вами объём работ и внесу исправления. Проверю, как работают ключевые страницы, и передам отчёт с результатами.',
		],
	],
	'points' => [
		'Проверяю время ответа сервера (TTFB), медленные SQL-запросы, работу темы и плагинов.',
		'Подбираю формат изображений WebP или AVIF. Откладываю загрузку фото ниже первого экрана, а главное изображение загружаю сразу.',
		'Выделяю стили первого экрана (Critical CSS), настраиваю предзагрузку шрифтов и убираю лишние CSS и JavaScript на отдельных страницах.',
		'Проверяю автоматически загружаемые настройки в wp_options, частоту запросов Heartbeat и кеширование страниц и объектов.',
	],
	'steps' => [
		'Замеряю загрузку в PageSpeed Insights и GTmetrix. На смартфоне повторяю действие, при котором вы замечаете задержку.',
		'Сохраняю резервную копию файлов и базы данных. Сложные изменения сначала проверяю на тестовой копии.',
		'Вношу правки поэтапно. После каждого этапа проверяю вёрстку, меню и формы, а в магазине — ещё и фильтры, корзину и оформление заказа.',
		'Повторяю замеры в тех же условиях. В отчёте показываю, что ускорилось и какие ограничения остались.',
	],
	'question' => 'Почему главная открывается быстро, а оформление заказа тормозит?',
	'example' => 'Главную страницу сервер может отдать из кеша. В корзине после смены адреса магазину приходится заново запрашивать тарифы у службы доставки. Я измеряю время этого запроса отдельно. После настройки кеша открываю магазин в двух сессиях и проверяю, что каждый покупатель видит только свою корзину и свой личный кабинет.',
	'details' => [
		'Что покажут Core Web Vitals' => 'LCP показывает, как быстро появляется самый крупный видимый элемент, INP — как быстро страница реагирует на действия, CLS — насколько сильно смещается содержимое. Например, если при загрузке баннера кнопка заказа уезжает из-под пальца, проверяю, зарезервировано ли место под баннер.',
		'Как оцениваю результат' => 'Сравниваю время до появления товара, отклик фильтра и пересчёт доставки. Балл PageSpeed сам по себе не показывает, сколько покупатель ждёт итоговую сумму заказа.',
		'С чем работаю' => 'Оптимизирую сайты на Elementor, WoodMart, WooCommerce и индивидуальных темах с ACF. В зависимости от хостинга подбираю WP Rocket, FlyingPress или LiteSpeed Cache. Проверяю настройки PHP и возможность использовать Redis, FastCGI-кеш или CDN.',
	],
	'related' => ['/services/ispravlenie-oshibok-wordpress/' => 'Исправление ошибок сайта и оформления заказа'],
	'brief' => 'Пришлите ссылки на 2–3 медленные страницы и укажите устройство. Опишите, где приходится ждать, например при выборе размера товара или смене города доставки. Если задержки появились после обновления темы или установки плагина, напишите, что изменилось.',
]);
