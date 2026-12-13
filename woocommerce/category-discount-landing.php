<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'Category Discount — автоматические скидки по категориям для WooCommerce';
$features = [
	'Процентные и фиксированные скидки' => 'Задайте −15% на зимнюю коллекцию или −500 ₽ на каждый товар выбранного раздела.',
	'Запуск и остановка по расписанию' => 'Укажите дату и время старта и завершения. Скидка на выходные включится и отключится автоматически.',
	'Условия по сумме и количеству' => 'Например, −10% при покупке от двух товаров категории или −20% при заказе товаров раздела от 5 000 ₽.',
	'Правила по ролям покупателей' => 'Проводите закрытые акции для зарегистрированных клиентов, VIP-покупателей или оптовых групп.',
	'Точечные исключения' => 'Оставьте обычную цену для новой коллекции, отдельных товаров или подкатегорий.',
	'Приоритеты акций' => 'Если товар подходит под два правила, применяется правило с более высоким приоритетом.',
];
$stages = [
	'Каталог и поиск' => 'Для действующей скидки покупатель видит старую перечёркнутую цену и новую цену.',
	'Карточка товара' => 'Стоимость пересчитывается при выборе вариации, например размера, цвета или объёма.',
	'Корзина' => 'Скидка за количество или сумму применяется, когда корзина соответствует условиям акции. Промокод не нужен.',
	'Заказ и админка' => 'Итоговая сумма учитывает применённое правило. Менеджеру не нужно вручную корректировать заказ.',
];
$plans = [
	['Базовый', '3 900 ₽', 'Лицензия на один сайт, ZIP-архив для самостоятельной установки и инструкция по настройке правил.', 'Заказать плагин'],
	['Под ключ', '7 900 ₽', 'Установка, проверка совместимости с темой и плагинами цен и корзины, настройка первых трёх акций.', 'Заказать установку и настройку'],
];
$faq = [
	'Не собьются ли цены при обмене с 1С или МойСклад?' => 'Плагин рассчитывает скидку динамически и сохраняет исходные поля цен WooCommerce. Перед запуском проверю сценарий обмена, если выгрузка читает текущие цены через WooCommerce.',
	'Что будет, если у товара уже есть цена распродажи?' => 'При настройке акции согласуем, какую цену брать за основу и какие товары исключить. Приоритеты помогут избежать наложения правил.',
	'Подойдёт ли плагин для WoodMart или кастомной темы?' => 'Плагин рассчитан на стандартный вывод цен WooCommerce. В пакете «Под ключ» проверю каталог, вариации и корзину на вашей теме, включая нестандартные шаблоны.',
	'Как плагин поведёт себя на каталоге из 10 000 товаров?' => 'Скидка рассчитывается при работе с выбранными товарами, поэтому массовая перезапись каталога не требуется. На крупном магазине скорость стоит проверить с его темой, фильтрами и правилами.',
];
$telegram_url = add_query_arg('text', rawurlencode('Здравствуйте! Интересует Category Discount для WooCommerce.'), 'https://t.me/+79250404189');
$catalog_url = home_url('/plugins/');

wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url($catalog_url); ?>">Плагины</a> / <span aria-current="page">Category Discount</span>
			</nav>
			<div class="acSplit">
				<div>
					<h1><?php echo esc_html($title); ?></h1>
					<p>Запустите акцию на целый раздел каталога одним правилом. Покупатель увидит новую цену и получит скидку без промокода, а вам не придётся править цены в сотнях карточек.</p>
					<ul>
						<li>Исходные цены сохраняются в WooCommerce.</li>
						<li>Скидка учитывает выбранный размер, цвет и другие вариации.</li>
						<li>Можно задать расписание, сумму, количество, роли и исключения.</li>
					</ul>
					<p><strong>От 3 900 ₽</strong> за лицензию на один сайт</p>
					<div class="pluginActions">
						<a class="pluginButton" href="#category-discount-prices">Заказать плагин</a>
						<a class="pluginButton acSecondary" href="<?php echo esc_url($telegram_url); ?>">Задать вопрос в Telegram</a>
					</div>
				</div>
				<?php if ($args['image_ids']) : ?>
					<?php get_template_part('woocommerce/plugin-gallery', null, ['image_ids' => $args['image_ids']]); ?>
				<?php else : ?>
					<div class="acCard"><?php echo wp_get_attachment_image(1231, 'large'); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container">
			<h2>Когда одной цены распродажи или купона мало</h2>
			<p>Чтобы устроить акцию на выходные для 500 товаров, создайте одно правило на категорию и задайте время окончания. При обычной распродаже приходится проверять цены отдельных товаров и вариаций. Купон даёт скидку после ввода кода, поэтому покупатель может увидеть в каталоге только исходную цену.</p>
			<h2>Что можно настроить</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $features]); ?>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Что видит покупатель</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $stages]); ?>
			<div class="acSplit acCard acFeature">
				<div>
					<h3>Пример акции на зимнюю коллекцию</h3>
					<p>Правило даёт −15% на зимнюю коллекцию с пятницы по воскресенье. Товары из соседних разделов остаются по обычным ценам.</p>
					<?php if ($args['demo_url']) : ?>
						<a class="pluginTextLink" href="<?php echo esc_url($args['demo_url']); ?>" target="_blank" rel="noopener noreferrer">Открыть демо <span aria-hidden="true">↗</span></a>
					<?php endif; ?>
				</div>
				<div class="acExample">
					<h4>Пример расчёта</h4>
					<dl>
						<dt>Куртка, зимняя коллекция</dt><dd><del>6 000 ₽</del> <strong>5 100 ₽</strong></dd>
						<dt>Рюкзак, аксессуары</dt><dd>2 000 ₽</dd>
						<dt>Итого в корзине</dt><dd>7 100 ₽</dd>
						<dt>Экономия</dt><dd>900 ₽</dd>
					</dl>
				</div>
			</div>
		</div>
	</section>
	<section class="acBand acTint" id="category-discount-prices">
		<div class="pluginLanding__container">
			<h2>Стоимость плагина и внедрения</h2>
			<div class="acGrid">
				<?php foreach ($plans as $index => [$name, $price, $description, $button]) : ?>
					<article class="acCard acPlan<?php echo 1 === $index ? ' acDark' : ''; ?>">
						<h3><?php echo esc_html($name); ?></h3>
						<strong class="acPrice"><?php echo esc_html($price); ?></strong>
						<p><?php echo esc_html($description); ?></p>
						<a class="pluginButton" href="#plugin-request" data-plugin-plan="<?php echo esc_attr($name); ?>"><?php echo esc_html($button); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container acSplit">
			<div>
				<h2>Где пригодится</h2>
				<ul>
					<li>Сезонные акции и «Чёрная пятница» с автоматическим отключением.</li>
					<li>Распродажа остатков в отдельных разделах.</li>
					<li>Оптовые скидки по ролям клиентов.</li>
					<li>Скидка при покупке заданного количества товаров категории.</li>
				</ul>
			</div>
			<div>
				<h2>Совместимость и сохранность цен</h2>
				<p>Ориентиры для проверки: WordPress 6.0+, WooCommerce 7.0+, PHP 7.4–8.3 и HPOS. Поддерживаются простые и вариативные товары.</p>
				<p>Правила не перезаписывают сохранённые значения <code>_regular_price</code> и <code>_sale_price</code>. Это важно для магазинов с обменом с 1С, МойСклад или Яндекс Маркетом.</p>
			</div>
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
				<h2>Проверить совместимость с вашим магазином</h2>
				<p>Оставьте ссылку на сайт и опишите механику скидок. Проверю тему, корзину, фильтры и обмен с 1С и помогу запустить акцию.</p>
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
