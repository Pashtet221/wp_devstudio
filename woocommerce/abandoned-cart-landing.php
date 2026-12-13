<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'Abandoned Cart — плагин возврата брошенных корзин для WooCommerce';
$benefits = [
	'Разовая оплата' => 'Плагин устанавливается в ваш WordPress. Ежемесячная подписка на отдельный сервис возврата корзин не требуется.',
	'Работа внутри WordPress' => 'Корзины и отчёты доступны в админке магазина. Перед запуском проверяем работу оформления после установки.',
	'Под ваш чекаут' => 'При внедрении проверяем кастомные поля и одностраничное оформление, а также сценарии с вашей оплатой и доставкой.',
	'Отправка через ваш SMTP' => 'Подключаем отправку от домена магазина и проверяем тестовые письма перед запуском цепочки.',
];
$steps = [
	'01 Сохраняем корзину' => 'Покупатель вводит email на оформлении и закрывает вкладку. Плагин сохраняет состав корзины и применённые купоны.',
	'02 Ждём заданное время' => 'Например, после 30 минут бездействия плагин отмечает корзину как брошенную.',
	'03 Напоминаем письмом' => 'Сначала отправляем напоминание. Через 24 часа можно отправить второе письмо с купоном.',
	'04 Возвращаем к покупке' => 'Покупатель открывает персональную ссылку и продолжает заказ с актуальными ценами и остатками.',
];
$features = [
	['Определение брошенной корзины', 'Настройте период бездействия. Плагин различает гостей и зарегистрированных покупателей, устраняет дубли и прекращает сценарий после оформления заказа.', 'Триггеры и исключения', ['Бездействие' => '30 минут', 'Покупатели' => 'Гости и аккаунты', 'Исключения' => 'Товар, категория, роль, статус']],
	['Сценарии возврата', 'Запустите одно письмо или серию с разными задержками. Добавляйте имя покупателя, список товаров, сумму корзины, купон и персональную кнопку. Исключайте отдельные товары, категории, роли и статусы.', 'Шаблоны писем и переменные', ['Письмо №1' => 'Напоминание', 'Письмо №2' => 'Купон через 24 часа', 'Поля шаблона' => 'Имя, товары, сумма, купон, ссылка']],
	['Восстановление корзины', 'Защищённая ссылка возвращает доступные товары, вариации и количество. Плагин сверяет цены и наличие в момент восстановления. После покупки цепочка останавливается.', 'Состав корзины', ['Товары и вариации' => 'Восстановлены', 'Цены и остатки' => 'Проверены', 'После покупки' => 'Напоминания остановлены']],
	['Аналитика и приватность', 'В отчёте видно, сколько корзин брошено и восстановлено, сколько завершилось заказом и какую выручку принесли возвраты. Срок хранения регулируется. Отправка учитывает согласия и правила магазина.', 'Отчёт по возвратам', ['Брошено' => '124', 'Восстановлено' => '26', 'Заказы' => '18', 'Выручка' => '148 500 ₽']],
];
$compatibility = [
	'WordPress и WooCommerce' => 'Ориентир для проверки — WordPress 6.0+, WooCommerce 7.0+, PHP 7.4–8.3 и режим HPOS. Подтвердим по вашей конфигурации.',
	'Темы и оформление' => 'WoodMart, Flatsome, Storefront и кастомные темы. Проверяем поля чекаута, способы оплаты и доставку, в том числе СДЭК и Почту России.',
	'Язык и согласия' => 'При проверке учитываем русский интерфейс, кириллицу в письмах, чекбокс согласия и настройки хранения контактов.',
];
$plans = [
	['Готовый плагин', '4 900 ₽', 'Для магазина со своим разработчиком.', ['Лицензия на один сайт', 'ZIP-файл и инструкция', 'Обновления в течение года'], 'Заказать плагин'],
	['Внедрение под ключ', '9 900 ₽', 'Для магазина, которому нужна готовая цепочка писем.', ['Лицензия, установка и тест чекаута', 'Настройка SMTP', 'Два письма в стиле магазина', 'Настройка купонов и сценария'], 'Заказать внедрение'],
	['Кастомная разработка', 'По задаче', 'Для магазинов с особыми требованиями к оформлению, CRM или каналам связи.', ['Адаптация готового плагина или разработка отдельного решения', 'Интеграции и логика под ваш процесс', 'Оценка до начала разработки'], 'Описать задачу'],
];
$faq = [
	'Будет ли конфликт с моей темой или чекаутом?' => 'Перед запуском проверим совместимость. Если кастомный чекаут требует адаптации, согласуем объём работ заранее.',
	'Что произойдёт, если товар закончился или изменил цену?' => 'При возврате проверяются актуальные цены и остатки. В корзину вернутся доступные позиции.',
	'Можно ли отправлять SMS или сообщения в Telegram и WhatsApp?' => 'Такие каналы можно подключить отдельной интеграцией с вашим сервисом отправки.',
	'Какая гарантия на внедрение?' => 'Проект условия для согласования: полный возврат оплаты за внедрение, если плагин не заработает на вашем сайте и проблему не удастся устранить.',
];
$related_names = [
	'hivepress-map-listings' => 'HivePress Map Listings',
	'avtomaticheskie-maski-telefonov' => 'Автоматические маски телефонов',
	'acf-bulk-editor' => 'ACF Bulk Editor',
	'avtogorod-dlya-sdek-i-woocommerce' => 'Автогород для СДЭК и WooCommerce',
];
$catalog_url = home_url('/plugins/');
$telegram = add_query_arg('text', rawurlencode('Здравствуйте! Интересует Abandoned Cart для WooCommerce.'), 'https://t.me/+79250404189');
wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url($catalog_url); ?>">Плагины</a> / <span aria-current="page">Abandoned Cart</span>
			</nav>
			<div class="acSplit">
				<div>
					<p class="acEyebrow">Плагин для WooCommerce</p>
					<h1><?php echo esc_html($title); ?></h1>
					<p>Покупатель ушёл с оформления? Напомните ему о заказе автоматически и дайте ссылку, по которой он сможет продолжить покупку.</p>
					<ul>
						<li>Сохраняет корзину, когда покупатель вводит email.</li>
						<li>Отправляет письма со ссылкой на корзину и купоном.</li>
						<li>Работает в вашем WordPress за разовую оплату.</li>
					</ul>
					<div class="pluginActions">
						<a class="pluginButton" href="#abandoned-cart-prices">Посмотреть цены</a>
						<a class="pluginButton acSecondary" href="#abandoned-cart-demo">Посмотреть демо</a>
					</div>
				</div>
				<div class="acDemo">
					<div class="acCard">
						<p class="acEyebrow">Демо письма · Ваш магазин</p>
						<h2>Вы оставили товары в корзине</h2>
						<p>Мы сохранили выбранные товары. Продолжите заказ по ссылке. Код RETURN10 даёт скидку 10%.</p>
						<span class="acSampleButton">Вернуться в корзину</span>
					</div>
					<div class="acCard">
						<p class="acEyebrow">Возвращённая выручка · Пример</p>
						<strong class="acPrice">148 500 ₽</strong>
						<p>Демонстрационные данные</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container">
			<h2>Что вы получаете при покупке</h2>
			<p>Готовый сценарий возврата заказов внутри WooCommerce с проверкой на вашем магазине перед запуском.</p>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $benefits]); ?>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Как вернуть покупателя в корзину</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $steps]); ?>
		</div>
	</section>
	<section class="acBand acTint" id="abandoned-cart-demo">
		<div class="pluginLanding__container">
			<h2>Возможности плагина</h2>
			<p>Посмотрите, какие условия можно задать для писем, как восстанавливается корзина и что видно в отчёте.</p>
			<?php foreach ($features as [$heading, $copy, $demo, $fields]) : ?>
				<article class="acSplit acCard acFeature">
					<div><h3><?php echo esc_html($heading); ?></h3><p><?php echo esc_html($copy); ?></p></div>
					<div class="acExample">
						<h4>Демо · <?php echo esc_html($demo); ?></h4>
						<dl>
							<?php foreach ($fields as $label => $value) : ?>
								<dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd>
							<?php endforeach; ?>
						</dl>
						<?php if ('Отчёт по возвратам' === $demo) : ?><p>Демонстрационные данные</p><?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Подойдёт ли плагин вашему магазину?</h2>
			<p>Проверяем версии и сценарий оформления до установки. Пришлите адрес магазина, чтобы мы могли проверить ваш чекаут.</p>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $compatibility]); ?>
		</div>
	</section>
	<section class="acBand acTint" id="abandoned-cart-prices">
		<div class="pluginLanding__container">
			<h2>Плагин, внедрение или разработка под задачу</h2>
			<p>Выберите вариант под ваш магазин. Цены для готового плагина и внедрения приведены для примера.</p>
			<div class="acGrid">
				<?php foreach ($plans as $index => [$name, $price, $intro, $items, $button]) : ?>
					<article class="acCard acPlan<?php echo 1 === $index ? ' acDark' : ''; ?>">
						<h3><?php echo esc_html($name); ?></h3>
						<strong class="acPrice"><?php echo esc_html($price); ?></strong>
						<p><?php echo esc_html($intro); ?></p>
						<ul>
							<?php foreach ($items as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
						</ul>
						<a href="#plugin-request" class="pluginButton" data-plugin-plan="<?php echo esc_attr($name); ?>"><?php echo esc_html($button); ?></a>
					</article>
				<?php endforeach; ?>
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
				<h2>Проверим совместимость и рассчитаем стоимость для вашего магазина</h2>
				<p>Пришлите ссылку на магазин и коротко опишите задачу. Павел ответит лично, посмотрит ваш чекаут и предложит вариант запуска.</p>
				<a class="pluginButton acSecondary" href="<?php echo esc_url($telegram); ?>">Написать в Telegram</a>
			</div>
			<div class="acCard">
				<?php get_template_part('woocommerce/plugin-request-form', null, ['product_id' => $product->get_id()]); ?>
			</div>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Другие готовые решения</h2>
			<div class="acGrid">
				<?php foreach ($related_names as $slug => $name) :
					$related = get_page_by_path($slug, OBJECT, 'product');
					if (!$related || 'publish' !== $related->post_status) {
						continue;
					}
					?>
					<a class="acCard acExample" href="<?php echo esc_url(get_permalink($related)); ?>"><?php echo esc_html($name); ?></a>
				<?php endforeach; ?>
			</div>
			<a class="pluginTextLink" href="<?php echo esc_url($catalog_url); ?>">Все плагины</a>
		</div>
	</section>
</main>
<?php
do_action('woocommerce_after_single_product');
get_footer('shop');
