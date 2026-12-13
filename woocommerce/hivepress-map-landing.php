<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'HivePress Map Listings — вывод объявлений на Яндекс Картах';
$plans = [
	['Базовый', '3 500 ₽', 'Архив плагина для самостоятельной установки и инструкция по подключению API-ключа Яндекс Карт.'],
	['Стандарт', '8 500 ₽', 'Подключение под ключ: установка плагина, помощь с получением и настройкой API-ключа Яндекс Карт, базовая настройка маркеров и карточки под вашу тему.'],
	['Премиум', '18 000 ₽', 'Всё из пакета «Стандарт», плюс индивидуальная вёрстка карточки, группировка меток при отдалении, вывод дополнительных полей HivePress и адаптация под нестандартный шаблон.'],
];
$features = [
	'Интерактивные маркеры' => 'Опубликованные объявления отображаются по координатам. Для большого каталога можно добавить группировку близких меток с указанием числа объектов.',
	'Карточка объявления по клику' => 'При нажатии на метку открывается карточка с фотографией, заголовком, ценой, ключевым атрибутом и ссылкой на объявление.',
	'Связь с поиском и фильтрами' => 'При выборе города, категории или других параметров карта обновляется по результатам поиска HivePress.',
	'Размещение через шорткод' => 'Выведите карту на главной, в каталоге или на отдельной странице «Поиск на карте».',
	'Управление на смартфонах' => 'Карту можно масштабировать жестами, а карточки объявлений открываются на узких экранах.',
	'Загрузка только там, где есть карта' => 'Скрипты Яндекс Карт загружаются на страницах, где выведена карта.',
];
$faq = [
	'Нужно ли платить Яндексу за использование карт?' => 'Это зависит от способа использования API и нагрузки. У Яндекса есть бесплатные условия для подходящих проектов, а лимиты и правила отличаются по продуктам. Перед запуском проверю, какой тариф подходит вашему сайту.',
	'Нужен ли HivePress Geolocation?' => 'Для этого плагина официальное дополнение Geolocation не требуется. Если оно уже установлено, проверю, как перенести координаты существующих объявлений.',
	'Можно ли изменить маркеры и карточку объявления?' => 'В пакете «Стандарт» настрою базовый вид под вашу тему. В «Премиуме» можно использовать свои иконки, выводить цену прямо на метке, сверстать карточку под ваш дизайн и добавить кластеризацию.',
	'Как карта работает на мобильных телефонах?' => 'Карта поддерживает масштабирование жестами. Карточка объявления адаптируется под ширину экрана.',
	'Что с лицензией, обновлениями и поддержкой?' => 'Покупка даёт право пользоваться плагином на одном сайте. Для карты нужен отдельный API-ключ Яндекса, который оформляется на ваш аккаунт. Совместимость с вашей версией WordPress и HivePress, объём поддержки и условия обновления согласуем до заказа.',
];
$telegram = add_query_arg('text', rawurlencode('Здравствуйте! Интересует подключение HivePress Map Listings.'), 'https://t.me/+79250404189');

wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding mapLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url(home_url('/plugins/')); ?>">Плагины</a> / <span aria-current="page">HivePress Map Listings</span>
			</nav>
			<div class="<?php echo $args['image_ids'] ? 'acSplit' : ''; ?>">
				<div>
					<h1><?php echo esc_html($title); ?></h1>
					<p>Готовый плагин для каталогов и досок объявлений на HivePress. Добавьте Яндекс Карты с метками, карточками объявлений и фильтрацией по городу и параметрам.</p>
					<ul>
						<li>Яндекс Карты с привычным поиском адресов по России и СНГ.</li>
						<li>Фото, цена и ссылка на объявление по клику на метку.</li>
						<li>Обновление карты при поиске и выборе категорий HivePress.</li>
					</ul>
					<div class="pluginActions">
						<a class="pluginButton" href="#map-plans">Заказать подключение</a>
						<?php if ($args['demo_url']) : ?>
							<a class="pluginButton acSecondary" href="<?php echo esc_url($args['demo_url']); ?>" target="_blank" rel="noopener noreferrer">Смотреть живое демо <span aria-hidden="true">↗</span></a>
						<?php endif; ?>
					</div>
				</div>
				<?php get_template_part('woocommerce/plugin-gallery', null, ['image_ids' => $args['image_ids']]); ?>
			</div>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container">
			<h2>Зачем подключать Яндекс Карты к HivePress</h2>
			<p>Стандартное расширение HivePress Geolocation поддерживает Google Maps и Mapbox. Для каталогов в России и СНГ Яндекс Карты дают привычный интерфейс и поиск по местным адресам. API-ключ регистрируется в аккаунте Яндекса.</p>
			<h2>Возможности плагина</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $features]); ?>
		</div>
	</section>
	<section class="acBand" id="map-plans">
		<div class="pluginLanding__container" data-map-plans>
			<h2>Выберите пакет подключения</h2>
			<fieldset class="mapPlanOptions" hidden>
				<legend>Пакет</legend>
				<?php foreach ($plans as $index => [$name]) : ?>
					<label><input type="radio" name="map-plan" value="<?php echo esc_attr($index); ?>" <?php checked($index, 0); ?>> <?php echo esc_html($name); ?></label>
				<?php endforeach; ?>
			</fieldset>
			<div aria-live="polite">
				<?php foreach ($plans as $index => [$name, $price, $description]) : ?>
					<article class="acCard mapPlan" data-map-plan="<?php echo esc_attr($index); ?>">
						<h3><?php echo esc_html($name); ?></h3>
						<strong class="acPrice"><?php echo esc_html($price); ?></strong>
						<p><?php echo esc_html($description); ?></p>
						<a class="pluginButton" href="#plugin-request" data-plugin-plan="<?php echo esc_attr($name); ?>">Заказать подключение</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container acSplit">
			<div>
				<h2>Технические требования</h2>
				<ul>
					<li>WordPress 6.0 или новее и актуальная версия HivePress.</li>
					<li>ListingHive, RentalHive, TaskHive, JobHive, ExpertHive или кастомная тема на базе HivePress.</li>
					<li>Аккаунт в кабинете разработчика Яндекса и подходящий тариф API.</li>
				</ul>
			</div>
			<div>
				<h2>Что понадобится для установки</h2>
				<ol>
					<li>Ссылка на сайт. После согласования работ понадобится временный доступ в админку WordPress.</li>
					<li>Список полей для карточки объявления, например фото, цена, телефон или категория.</li>
					<li>API-ключ Яндекс Карт. Если ключа ещё нет, помогу его зарегистрировать и настроить.</li>
				</ol>
			</div>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Частые вопросы</h2>
			<?php foreach ($faq as $question => $answer) : ?>
				<article class="acCard acExample acFaq"><h3><?php echo esc_html($question); ?></h3><p><?php echo esc_html($answer); ?></p></article>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="acBand acDark" id="plugin-request">
		<div class="pluginLanding__container acSplit">
			<div>
				<h2>Проверю ваш сайт и подскажу оптимальный вариант подключения</h2>
				<p>Оставьте ссылку на проект и контакт. Посмотрю вашу тему на HivePress, проверю структуру объявлений и помогу выбрать подходящий пакет без переплат.</p>
				<a class="pluginButton acSecondary" href="<?php echo esc_url($telegram); ?>">Написать в Telegram</a>
			</div>
			<div class="acCard">
				<?php get_template_part('woocommerce/plugin-request-form', null, ['product_id' => $product->get_id()]); ?>
			</div>
		</div>
	</section>
</main>
<?php
do_action('woocommerce_after_single_product');
get_footer('shop');
