<?php
/*
Template Name: Услуга — Импорт товаров в WooCommerce
Template Post Type: service
*/
defined('ABSPATH') || exit;

require_once __DIR__ . '/service-template-renderer.php';

// Decorative icons are scoped to this page and need no external font or script.
add_action('wp_head', static function () {
	?>
	<style>
		.wpds-service-lite--plans {
			--import-ink: #167645;
			--import-tint: #e6f7ed;
		}
		.wpds-service-lite--plans .wpds-service-lite__plans .wpds-service-lite__card:last-child {
			--import-ink: #265baa;
			--import-tint: #eaf2ff;
			border-top-color: #5489d6;
		}
		.wpds-service-lite--plans .wpds-service-lite__plans .wpds-service-lite__price { color: var(--import-ink); }
		.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3),
		.wpds-service-lite--plans dt {
			display: flex;
			align-items: center;
			gap: 12px;
		}
		.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3)::before,
		.wpds-service-lite--plans dt::before {
			content: "";
			width: 44px;
			height: 44px;
			flex: none;
			border-radius: 14px;
			background: var(--import-tint) var(--import-icon) center / 24px no-repeat;
		}
		.wpds-service-lite--plans .wpds-service-lite__details {
			display: grid;
			grid-template-columns: repeat(auto-fit,minmax(min(100%,250px),1fr));
			gap: 12px;
			margin: 22px 0;
		}
		.wpds-service-lite--plans .wpds-service-lite__details > div {
			padding: 18px;
			background: #f7faf8;
			border: 1px solid #e6eee9;
			border-radius: 16px;
		}
		.wpds-service-lite--plans .wpds-service-lite__details dt { margin: 0 0 10px; }
		.wpds-service-lite--plans dt::before { width: 34px; height: 34px; border-radius: 10px; background-size: 20px; }
		.wpds-service-lite--plans .wpds-service-lite__steps { counter-reset: stage; padding: 0; list-style: none; }
		.wpds-service-lite--plans .wpds-service-lite__steps li {
			counter-increment: stage;
			position: relative;
			padding-left: 40px;
		}
		.wpds-service-lite--plans .wpds-service-lite__steps li::before {
			content: counter(stage);
			position: absolute;
			left: 0;
			top: 0;
			width: 28px;
			line-height: 28px;
			text-align: center;
			border-radius: 50%;
			background: var(--import-tint);
			color: var(--import-ink);
			font-weight: 700;
		}
		.wpds-service-lite--plans .wpds-service-lite__plans h3 {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 16V3m-5 5 5-5 5 5M4 14v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans .wpds-service-lite__plans .wpds-service-lite__card:last-child h3 {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21 10a9 9 0 0 0-15-5L3 8m0-5v5h5M3 14a9 9 0 0 0 15 5l3-3m0 5v-5h-5'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans .wpds-service-lite__grid h2 {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 2 3 6v6q0 6 9 10 9-4 9-10V6zM8 12l3 3 5-6'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans .wpds-service-lite__grid .wpds-service-lite__card:last-child h2 {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 6l2 2 4-5M12 6h9M3 16l2 2 4-5M12 16h9'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans .wpds-service-lite__section.wpds-service-lite__card h2 {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M7 7l-5 5 5 5m10-10 5 5-5 5M14 4l-4 16'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans .wpds-service-lite__section.wpds-service-lite__card:last-child h2 {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 4h18v13H9l-6 4zM7 9h10M7 13h6'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans dt {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 2h9l5 5v15H5zM14 2v6h5M9 12h6M9 16h6'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans div:nth-child(2) > dt {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 2 2 7l10 5 10-5zM2 12l10 5 10-5M2 17l10 5 10-5'/%3E%3C/svg%3E");
		}
		.wpds-service-lite--plans div:nth-child(3) > dt {
			--import-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 7h4m4 0h10M3 17h10m4 0h4M7 7a2 2 0 1 0 4 0 2 2 0 1 0-4 0m6 10a2 2 0 1 0 4 0 2 2 0 1 0-4 0'/%3E%3C/svg%3E");
		}
		@media (max-width: 480px) {
			.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3) { font-size: 21px; line-height: 1.22; text-wrap: balance; }
			.wpds-service-lite--plans .wpds-service-lite__card :is(h2,h3)::before { width: 36px; height: 36px; background-size: 21px; border-radius: 11px; }
		}
	</style>
	<?php
});

$import_plans = [
	[
		'title' => 'Разовая загрузка',
		'price' => 'от 15 000 ₽',
		'text' => 'Для запуска магазина или добавления новой коллекции. Загружу товары из подготовленного файла, распределю по категориям и сверю результат с исходным каталогом.',
	],
	[
		'title' => 'Настройка повторного импорта',
		'price' => 'от 20 000 ₽',
		'text' => 'Для регулярных обновлений от поставщика. Настрою поиск товаров по артикулу или внешнему ID и обновление выбранных полей. Проверю, что при повторном запуске не появляются дубли.',
	],
];

wpds_render_service_template([
	'title' => 'Импорт товаров в WooCommerce',
	'badge' => 'Каталог магазина',
	'subtitle' => 'Загружу каталог из Excel, CSV или XML либо настрою обновление цен и остатков по API. Сохраню ваши описания, фотографии и SEO-данные при обновлении существующих карточек.',
	'price' => $import_plans[0]['price'],
	'plans_heading' => 'Чем разовая загрузка отличается от настройки импорта?',
	'plans' => $import_plans,
	'cta' => 'Обсудить импорт',
	'points' => [
		'Сопоставлю столбцы файла с полями карточки и проверю, уникальны ли артикулы.',
		'Свяжу размеры и цвета с нужными товарами, проверю фотографии и цены каждой вариации.',
		'Защищу от перезаписи поля, которые вы ведёте вручную, включая адреса карточек и SEO-метатеги.',
		'Для регулярной загрузки настрою журнал ошибок. Если поставщик изменит структуру файла, проверка остановит импорт до записи данных. По согласованию подключу уведомления.',
	],
	'steps' => [
		'Проверю файл поставщика и сделаю резервную копию базы данных и медиафайлов.',
		'Проведу пробную загрузку 10–20 товаров. Вместе проверим простые карточки и товары с вариациями.',
		'После согласования загружу каталог партиями, чтобы ограничить нагрузку на сайт. Сверю количество позиций и разберу пропущенные строки.',
		'Передам отчёт и инструкцию по работе с каталогом. Для повторного импорта покажу, как запустить обновление и проверить журнал.',
	],
	'question' => 'С какими форматами и инструментами я работаю?',
	'example' => 'Для разовой загрузки CSV обычно подходит встроенный импортёр WooCommerce. Для сложных файлов использую WP All Import Pro или пишу PHP-скрипт с запуском по расписанию через Cron.',
	'details' => [
		'Источники' => 'CSV, Excel (XLSX), XML (YML и CommerceML), JSON и REST API.',
		'Данные каталога' => 'Категории, атрибуты, вариации, изображения, артикулы, цены и остатки.',
		'Дополнительные поля' => 'Мета-поля WordPress, поля ACF, заголовки и описания Yoast SEO и Rank Math.',
	],
	'related' => ['/services/perenos-tovarov-bez-poteri-seo-na-woocommerce/' => 'Перенос карточек с сохранением поисковых адресов'],
	'brief' => 'Пришлите ссылку на магазин и несколько строк файла с заголовками столбцов. Укажите количество товаров, как связаны размеры и цвета и нужна ли регулярная загрузка. Если каталог уже заполнен, перечислите поля, которые нельзя перезаписывать.',
]);
