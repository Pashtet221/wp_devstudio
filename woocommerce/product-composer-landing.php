<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'DS Product Composer — конструктор составных товаров и наборов для WooCommerce';
$features = [
	'Комплекты из нескольких товаров' => 'Объедините основную позицию, комплектующие и дополнительные услуги в одном товаре.',
	'Обязательные компоненты и дополнения' => 'Укажите, без чего комплект собрать нельзя и что покупатель может добавить по желанию.',
	'Удобный выбор' => 'Используйте переключатели для одной позиции, флажки для нескольких или выпадающий список.',
	'Фиксированная или расчётная цена' => 'Установите единую цену за комплект или рассчитывайте её по выбранным компонентам. Нестандартные правила согласуем отдельно.',
	'Ограничения по количеству' => 'Задайте минимальное и максимальное число компонентов в наборе или в отдельной группе.',
	'Товары с вариациями' => 'Добавляйте в набор позиции с выбором размера, цвета или модификации.',
	'Состав в корзине и заказе' => 'Покупатель проверяет выбранные позиции перед оплатой. Менеджер видит состав после оформления.',
	'Оформление под ваш магазин' => 'Настроим внешний вид конструктора под тему. Индивидуальная вёрстка входит в пакет «Премиум».',
];
$scenarios = [
	'Подарочные боксы' => 'Коробка, наполнение, упаковка и открытка с настройкой цены за каждое дополнение.',
	'Букеты и композиции' => 'Основа, декор, упаковка и дополнительные элементы в одной карточке.',
	'Техника и оборудование' => 'Устройство, совместимые аксессуары, крепления и расходники.',
	'Услуги с допопциями' => 'Базовая услуга и дополнения, например срочное исполнение или расширенный пакет.',
	'Пошаговая комплектация' => 'Группы выбора помогают покупателю последовательно собрать сложный заказ.',
];
$plans = [
	['Базовый', '20 000 ₽', 'Установка и базовая настройка', ['Установка плагина', 'Настройка одного или двух типовых составных товаров', 'Проверка корзины и оформления заказа']],
	['Стандарт', '25 000 ₽', 'Настройка под ваш каталог', ['Всё из пакета «Базовый»', 'Правила выбора и ограничения по количеству', 'Настройка расчёта цены', 'Адаптация под вашу тему WooCommerce']],
	['Премиум', '30 000 ₽', 'Индивидуальная логика и дизайн', ['Доработка логики под нестандартный конструктор', 'Индивидуальная вёрстка интерфейса выбора', 'Интеграция конструктора с вашим магазином']],
];
$faq = [
	'Подойдёт ли плагин для моего магазина?' => 'Перед началом посмотрю ваш магазин на WooCommerce, структуру товаров, тему и оформление заказа. По результатам предложу вариант подключения.',
	'Можно ли задавать обязательные и необязательные товары?' => 'Да. Для каждой группы можно указать, какие компоненты обязательны, какие служат дополнениями и сколько позиций можно выбрать.',
	'Как рассчитывается цена составного товара?' => 'Комплект может стоить фиксированную сумму или пересчитываться в зависимости от выбранных компонентов. Нестандартную формулу согласуем до начала работ.',
	'Будут ли отображаться выбранные позиции в заказе?' => 'Да. Состав сохраняется в корзине и передаётся в заказ, поэтому его видят покупатель и менеджер магазина.',
	'Подойдёт ли для сложного конструктора?' => 'Плагин поддерживает группы выбора и ограничения. Если нужны зависимости между опциями, особый расчёт или отдельная вёрстка, сначала разберём сценарий и согласуем объём доработок.',
];
$telegram_url = add_query_arg('text', rawurlencode('Здравствуйте! Интересует DS Product Composer для WooCommerce.'), 'https://t.me/+79250404189');

wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url(home_url('/plugins/')); ?>">Плагины</a> / <span aria-current="page">DS Product Composer</span>
			</nav>
			<div class="acSplit">
				<div>
					<h1><?php echo esc_html($title); ?></h1>
					<p>Дайте покупателю собрать подарочный набор, комплект техники или услугу с опциями прямо на странице товара. Так проще предложить аксессуары и упаковку, а менеджер получает заказ с готовым списком компонентов.</p>
					<ul>
						<li>Обязательные компоненты и дополнения с удобным выбором.</li>
						<li>Фиксированная цена комплекта или расчёт по составу.</li>
						<li>Выбранные позиции видны в корзине и заказе. Учёт остатков проверим при внедрении.</li>
					</ul>
					<p><strong>От 20 000 ₽</strong> за установку и базовую настройку</p>
					<div class="pluginActions">
						<a class="pluginButton" href="#plugin-request">Обсудить задачу</a>
						<a class="pluginButton acSecondary" href="<?php echo esc_url($telegram_url); ?>">Написать в Telegram</a>
						<a class="pluginButton acSecondary" href="#composer-prices">Посмотреть пакеты</a>
					</div>
				</div>
				<?php if ($args['image_ids']) : ?>
					<?php get_template_part('woocommerce/plugin-gallery', null, ['image_ids' => $args['image_ids']]); ?>
				<?php else : ?>
					<?php get_template_part('woocommerce/product-composer-example'); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container">
			<h2>Когда вариаций WooCommerce становится слишком много</h2>
			<p>Если в комплекте нужно выбрать основное устройство, аксессуары и упаковку, число комбинаций быстро растёт. С конструктором покупатель выбирает позиции по группам, видит стоимость до покупки и оформляет заказ без переписки с менеджером.</p>
			<h2>Что можно настроить</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $features]); ?>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Примеры составных товаров</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $scenarios]); ?>
			<?php if ($args['image_ids']) : ?>
				<div class="acFeature"><?php get_template_part('woocommerce/product-composer-example'); ?></div>
			<?php endif; ?>
			<?php if ($args['demo_url']) : ?>
				<p><a class="pluginTextLink" href="<?php echo esc_url($args['demo_url']); ?>" target="_blank" rel="noopener noreferrer">Открыть демо <span aria-hidden="true">↗</span></a></p>
			<?php endif; ?>
		</div>
	</section>
	<section class="acBand acTint" id="composer-prices">
		<div class="pluginLanding__container">
			<h2>Стоимость установки и настройки</h2>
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
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Что понадобится для подключения</h2>
			<ul>
				<li>Магазин на WordPress с настроенным WooCommerce.</li>
				<li>Ссылка на сайт. После согласования работ понадобится временный доступ к админке.</li>
				<li>Пример набора: обязательные позиции, дополнения и способ расчёта цены. Если состав пока не определён, помогу его продумать.</li>
				<li>По желанию — примеры интерфейса или требования к оформлению.</li>
			</ul>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container">
			<h2>Частые вопросы</h2>
			<?php foreach ($faq as $question => $answer) : ?>
				<article class="acCard acFaq"><h3><?php echo esc_html($question); ?></h3><p><?php echo esc_html($answer); ?></p></article>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="acBand acDark" id="plugin-request">
		<div class="pluginLanding__container acSplit">
			<div>
				<h2>Обсудим ваш товар и подберём конфигурацию</h2>
				<p>Оставьте контакт, ссылку на сайт и коротко опишите набор или конструктор. Оценю задачу, подскажу вариант настройки и сориентирую по стоимости.</p>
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
