<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'ACF Bulk Editor — массовое редактирование полей ACF для WordPress и WooCommerce';
$features = [
	'Заменить или дополнить значения' => 'Заполните пустые поля, замените устаревшие данные или добавьте элементы. Доступные действия зависят от типа поля.',
	'Выбрать нужные записи' => 'Обновляйте записи, страницы, товары WooCommerce и кастомные типы записей. Сначала определите, какие карточки должны измениться.',
	'Проверить правило на нескольких карточках' => 'Укажите тип записи, поле и новое значение. Проверьте результат на небольшой выборке, прежде чем запускать обновление для всего каталога.',
];
$plans = [
	['Базовый', '4 000 ₽', 'Для обновления простых полей ACF.', ['Записи, страницы, товары WooCommerce и другие типы записей', 'Массовое редактирование простых полей', 'Инструкция для самостоятельной установки и работы']],
	['Стандарт', '9 500 ₽', 'Для сложных полей и настройки на вашем сайте.', ['Всё из пакета «Базовый»', 'Работа с repeater, flexible content, group, relationship и gallery', 'Установка и базовая настройка под ваши записи или товары']],
	['Премиум', '16 000 ₽', 'Для сложных сценариев под ваш проект.', ['Всё из пакета «Стандарт»', 'Настройка правил обновления и дополнения данных', 'Проверка правил на ваших записях и товарах']],
];
$faq = [
	'Что делает ACF Bulk Editor?' => 'Редактирует значения полей ACF сразу у выбранных записей, страниц, товаров и других объектов WordPress. Это помогает подготовить каталог к запуску, миграции или обновлению.',
	'С какими полями работает плагин?' => 'В базовом пакете доступны текст, многострочный текст, числа, email, URL, переключатели, списки и даты. Работа с вложенными полями входит в «Стандарт» и «Премиум».',
	'Можно ли изменить сразу много товаров или записей?' => 'Да. Выбираете нужные позиции и применяете правило к общей выборке. Перед большой операцией полезно проверить результат на нескольких карточках.',
	'Поддерживаются ли WooCommerce и кастомные типы записей?' => 'Да. Плагин рассчитан на обычные записи, страницы, товары WooCommerce и зарегистрированные типы записей, к которым привязаны поля ACF.',
	'Можно ли добавить данные к существующим?' => 'Да, если структура поля поддерживает дополнение. Например, можно настроить добавление строк в повторитель и заранее проверить, какие строки должны сохраниться.',
	'Можно ли работать с repeater и flexible content?' => 'Да, в пакетах «Стандарт» и «Премиум». Перед настройкой пришлите пример структуры поля и ожидаемого результата.',
	'Нужно ли знание программирования?' => 'Для обычных операций достаточно интерфейса плагина. Если поля вложены или их значения зависят от отдельной логики сайта, помогу настроить правило.',
	'Можно ли отменить массовое обновление?' => 'Перед запуском сделайте резервную копию базы и проверьте правило на небольшой выборке. Если нужно вернуть значения, используйте резервную копию. Согласуйте способ восстановления до запуска, особенно если сайт продолжает принимать заказы.',
];
$telegram_url = add_query_arg('text', rawurlencode('Здравствуйте! Интересует ACF Bulk Editor.'), 'https://t.me/+79250404189');

wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url(home_url('/plugins/')); ?>">Плагины</a> / <span aria-current="page">ACF Bulk Editor</span>
			</nav>
			<div class="<?php echo $args['image_ids'] ? 'acSplit' : ''; ?>">
				<div>
					<h1><?php echo esc_html($title); ?></h1>
					<p class="acPrice">От 4 000 ₽</p>
					<p>Обновите значения ACF сразу у десятков или сотен товаров и записей. Выберите нужные карточки и примените одно правило из админки WordPress.</p>
					<ul>
						<li>Заполнение, замена и дополнение значений полей.</li>
						<li>Товары WooCommerce, страницы, записи и кастомные типы.</li>
						<li>Простые поля и сложные структуры, включая повторители и галереи.</li>
					</ul>
					<div class="pluginActions">
						<a class="pluginButton" href="#acf-bulk-prices">Выбрать пакет</a>
						<a class="pluginButton acSecondary" href="#plugin-request">Обсудить подключение</a>
						<?php if ($args['demo_url']) : ?>
							<a class="pluginButton acSecondary" href="<?php echo esc_url($args['demo_url']); ?>" target="_blank" rel="noopener noreferrer">Открыть демо <span aria-hidden="true">↗</span></a>
						<?php endif; ?>
					</div>
				</div>
				<?php get_template_part('woocommerce/plugin-gallery', null, ['image_ids' => $args['image_ids']]); ?>
			</div>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container">
			<h2>Как обновить сотни карточек одним правилом</h2>
			<p>Например, перед запуском каталога нужно заполнить срок гарантии у 200 товаров одной категории. Выберите товары и поле гарантии, проверьте изменение на нескольких карточках и примените его ко всей выборке.</p>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $features]); ?>
			<div class="acSplit acFeature">
				<article class="acCard"><h3>Простые поля</h3><p>Text, textarea, number, email, URL, true/false, select и date.</p></article>
				<article class="acCard"><h3>Сложные поля</h3><p>Repeater, flexible content, group, relationship и gallery. Входят в пакеты «Стандарт» и «Премиум».</p></article>
			</div>
		</div>
	</section>
	<section class="acBand" id="acf-bulk-prices">
		<div class="pluginLanding__container">
			<h2>Сравните пакеты</h2>
			<div class="acGrid">
				<?php foreach ($plans as $index => [$name, $price, $description, $items]) : ?>
					<article class="acCard acPlan<?php echo 1 === $index ? ' acDark' : ''; ?>">
						<h3><?php echo esc_html($name); ?></h3>
						<strong class="acPrice"><?php echo esc_html($price); ?></strong>
						<p><?php echo esc_html($description); ?></p>
						<ul>
							<?php foreach ($items as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
						</ul>
						<a class="pluginButton" href="#plugin-request" data-plugin-plan="<?php echo esc_attr($name); ?>">Обсудить пакет «<?php echo esc_html($name); ?>»</a>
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
					<li>WordPress с установленным Advanced Custom Fields или ACF PRO. Сложные поля требуют соответствующей версии ACF.</li>
					<li>Поля ACF уже привязаны к записям, страницам, товарам WooCommerce или своим типам записей.</li>
					<li>Если нужна установка, понадобится временный доступ к админке после согласования работ.</li>
				</ul>
			</div>
			<div>
				<h2>Что указать в заявке</h2>
				<ul>
					<li>Ссылку на сайт, тип и примерное количество записей. Уточните, нужны все карточки, отдельная категория или список ID.</li>
					<li>Название или ключ поля ACF, его тип и нужное действие: заменить, дополнить, очистить или заполнить пустые значения.</li>
					<li>Пример значения до и после обновления. Укажите WPML, Polylang или нестандартную логику, если они используются.</li>
				</ul>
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
				<h2>Проверим ваши поля ACF и подберём вариант настройки</h2>
				<p>Оставьте контакт, ссылку на сайт и коротко опишите, какие поля и у каких записей или товаров нужно обновить. Посмотрю структуру данных и подскажу подходящий пакет.</p>
				<a class="pluginButton acSecondary" href="<?php echo esc_url($telegram_url); ?>">Написать в Telegram</a>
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
