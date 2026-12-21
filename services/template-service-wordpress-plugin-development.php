<?php
/**
 * Template Name: Услуга — Разработка плагинов для WordPress
 * Template Post Type: service
 */

defined('ABSPATH') || exit;

wp_enqueue_style(
	'wpds-store-migration',
	get_theme_file_uri('assets/css/store-migration.css'),
	[],
	itb_company_asset_version('assets/css/store-migration.css')
);

$examples = [
	['Скидки по категориям', 'Category Discount применяет скидки по категориям товаров WooCommerce. Пример того, как правила магазина можно вынести в отдельный плагин.', '/plugins/category-discount/'],
	['Правила оформления заказа', 'Checkout Rules управляет условиями оформления. Это пример доработки сценария покупки под правила конкретного магазина.', '/plugins/checkout-rules/'],
	['Город доставки для СДЭК', 'Плагин определяет город в магазине на WooCommerce и помогает передать его в настройки доставки СДЭК.', '/plugins/avtogorod-dlya-sdek-i-woocommerce/'],
];

get_header();
?>

<main class="wpds-migration">
	<section class="wpds-migration__hero" aria-labelledby="plugin-service-title">
		<div class="wpds-migration__wrap">
			<h1 id="plugin-service-title">Разработка плагинов для WordPress и WooCommerce</h1>
			<p>Разработаю плагин под ваши правила скидок, оформления заказа, работы с каталогом или обмена данными. Перед оценкой проверю, как устроен действующий сайт и какие расширения уже используются.</p>
			<p><strong>Стоимость разработки — от 45 000 ₽</strong></p>
			<a class="wpds-migration__button" href="#plugin-request">Получить оценку разработки</a>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="plugin-examples">
		<h2 id="plugin-examples">Примеры готовых плагинов</h2>
		<div class="wpds-migration__grid wpds-migration__grid--three">
			<?php foreach ($examples as [$title, $description, $path]) : ?>
				<article class="wpds-migration__card">
					<h3><a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($title); ?></a></h3>
					<p><?php echo esc_html($description); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__soft" aria-labelledby="plugin-price">
		<div class="wpds-migration__wrap">
			<h2 id="plugin-price">От чего зависит стоимость</h2>
			<div class="wpds-migration__grid">
				<div class="wpds-migration__card">
					<h3>Плагин под один сценарий</h3>
					<p>Ориентир от 45 000 ₽ для отдельной функции с согласованными правилами. Например, скидка для выбранных товаров или дополнительная проверка при оформлении заказа.</p>
				</div>
				<div class="wpds-migration__card">
					<h3>Интеграции и сложные правила</h3>
					<p>Отдельно оцениваю связку с CRM, 1С и внешними API, несколько ролей пользователей и пересекающиеся правила оплаты или доставки. На смету влияют количество сценариев и проверок совместимости.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="plugin-process">
		<h2 id="plugin-process">Как проходит разработка</h2>
		<ol class="wpds-migration__steps">
			<li><h3>Разбираем задачу</h3><p>Фиксируем, кто будет пользоваться плагином, как должен выглядеть результат и на каких примерах его проверить.</p></li>
			<li><h3>Проверяем на тестовой копии</h3><p>Собираю плагин и проверяю совместимость с темой и расширениями. Для скидок, оплаты и доставки проверяю изменения от корзины до сохранённого заказа.</p></li>
			<li><h3>Запускаем и передаём</h3><p>Устанавливаю согласованную версию, передаю файлы и инструкции по настройке. Условия дальнейшей поддержки согласуем отдельно.</p></li>
		</ol>
	</section>

	<section class="wpds-migration__section wpds-migration__request" id="plugin-request" aria-labelledby="plugin-request-title">
		<div class="wpds-migration__wrap wpds-migration__grid">
			<div>
				<h2 id="plugin-request-title">Расскажите, какой плагин нужен</h2>
				<p>Пришлите ссылку на сайт, если он уже есть, и опишите пример задачи. Предложу решение и сориентирую по срокам и стоимости.</p>
				<a href="<?php echo esc_url(wpds_telegram_url()); ?>">Написать в Telegram</a>
			</div>
			<div class="wpds-migration__form">
				<?php echo do_shortcode('[smart_contact_form show_site_url="yes" task_placeholder="Например, нужно настроить скидки по правилам вашего магазина."]'); ?>
			</div>
		</div>
	</section>

	<div class="wpds-migration__wrap">
		<?php echo do_shortcode('[gl_related_blog_slider title="Статьи о разработке плагинов"]'); ?>
	</div>
</main>

<?php get_footer(); ?>
