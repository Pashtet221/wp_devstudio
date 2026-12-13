<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'Автозаполнение адресов и реквизитов по DaData для WooCommerce';
$features = [
	'Подсказки адреса и индекса' => 'Покупатель начинает вводить адрес и выбирает подсказку. Регион, город, улица, дом и индекс попадают в нужные поля оформления заказа.',
	'Реквизиты компании по ИНН' => 'Для организации или ИП доступен поиск по ИНН, ОГРН или названию. Из выбранной записи можно подставить наименование, ИНН, КПП, ОГРН и юридический адрес.',
	'Форма для физлиц и компаний' => 'При необходимости настрою переключатель. Поля компании появятся только для покупателя, который оформляет заказ от организации или ИП.',
	'Подсказки ФИО и проверка email' => 'Можно добавить подсказки имени, фамилии и отчества и предупреждение о распространённых опечатках в домене электронной почты.',
	'Связь с доставкой и учётной системой' => 'Привяжу подсказки к вашим полям и проверю, как заказ передаёт адрес и реквизиты в СДЭК, Почту России, 1С или другую подключённую систему.',
];
$included = [
	'Лицензия на плагин для вашего проекта.',
	'Установка и подключение к вашему API-ключу DaData.',
	'Привязка подсказок к полям адреса, индекса, ФИО и реквизитов.',
	'Настройка под вашу тему и действующую форму оформления заказа.',
	'Проверка оформления для физлиц и компаний и данных в заказе WooCommerce.',
];
$faq = [
	'Нужен ли API-ключ DaData и сколько он стоит?' => 'Да, нужен свой ключ из личного кабинета DaData. У сервиса есть бесплатный тариф для небольших объёмов. Лимиты и стоимость дополнительных запросов зависят от тарифа DaData.',
	'Подходит ли решение для физлиц, компаний и ИП?' => 'Да. Для частных покупателей настраиваются подсказки адреса и ФИО, для организаций и ИП — поиск по ИНН, ОГРН или названию. Набор видимых полей зависит от вашей формы заказа.',
	'Какие данные можно заполнить автоматически?' => 'Из подсказки можно взять регион, город, улицу, дом и индекс. Для компании доступны название, ИНН, КПП, ОГРН и юридический адрес, если эти данные есть в ответе сервиса. Квартиру покупатель может уточнить вручную.',
	'Можно ли подключить подсказки к нестандартному оформлению заказа?' => 'Проверю вашу форму, включая плагины доставки и дополнительные поля. Затем согласуем, какие подсказки куда подставлять.',
	'Будет ли плагин работать с моей темой?' => 'Подключение рассчитано на WooCommerce. На WoodMart, Flatsome, Astra и индивидуальных темах заранее проверю, как устроена форма заказа и какие дополнения уже меняют её поля.',
	'Как это помогает сократить ошибки в заказах?' => 'Покупатель может выбрать адрес или организацию из подсказок, поэтому ему приходится меньше вводить вручную. Менеджер получает данные в отдельных полях заказа, и их проще проверить или передать дальше.',
	'Можно ли учесть особые правила B2B или обмен с 1С?' => 'Да, на старте зафиксируем условия. Для отдельной логики B2B, CRM или 1С сначала проверю, какие данные ожидает ваша интеграция, и согласую объём доработки.',
];
$telegram_url = add_query_arg('text', rawurlencode('Здравствуйте! Интересует подключение DaData к WooCommerce.'), 'https://t.me/+79250404189');

wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url(home_url('/plugins/')); ?>">Плагины</a> / <span aria-current="page">Автозаполнение DaData</span>
			</nav>
			<div class="<?php echo $args['image_ids'] ? 'acSplit' : ''; ?>">
				<div>
					<h1><?php echo esc_html($title); ?></h1>
					<p class="acPrice">20 000 ₽</p>
					<p>Покупатель выбирает адрес из подсказки или находит компанию по ИНН. Остальные поля заполняются автоматически, поэтому покупателю меньше печатать, а менеджеру реже приходится уточнять индекс и реквизиты.</p>
					<ul>
						<li>Для физлиц — подсказки адреса, индекса и ФИО.</li>
						<li>Для компаний и ИП — поиск организации и заполнение реквизитов.</li>
						<li>Подключение под ключ к вашей форме оформления WooCommerce.</li>
					</ul>
					<div class="pluginActions">
						<a class="pluginButton" href="#plugin-request">Обсудить подключение</a>
						<a class="pluginButton acSecondary" href="<?php echo esc_url($telegram_url); ?>">Написать в Telegram</a>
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
			<h2>Как меняется оформление заказа</h2>
			<p>Вместо того чтобы заполнять город, улицу и индекс по отдельности, покупатель выбирает адрес из списка. При заказе от компании достаточно найти организацию. Поля доставки и счёта передаются в заказ в том виде, который нужен вашему магазину.</p>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $features]); ?>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container">
			<h2>Что входит во внедрение за 20 000 ₽</h2>
			<p>В стоимость входит запуск на вашем сайте: от подключения ключа до проверки заполненных полей в заказе WooCommerce.</p>
			<ul>
				<?php foreach ($included as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
			</ul>
		</div>
	</section>
	<section class="acBand acTint">
		<div class="pluginLanding__container acSplit">
			<div>
				<h2>Техническая совместимость</h2>
				<ul>
					<li>Ориентир для проверки — WordPress 6.0+, WooCommerce 7.0+ и используемый режим хранения заказов, включая HPOS.</li>
					<li>Стандартное оформление WooCommerce, популярные темы и индивидуальные формы. Совместимость конкретной конфигурации проверю до установки.</li>
				</ul>
			</div>
			<div>
				<h2>Что нужно для старта</h2>
				<ol>
					<li>Ссылка на магазин. Временный доступ к WordPress понадобится после согласования работ.</li>
					<li>Аккаунт DaData и API-ключ. Если аккаунта ещё нет, подскажу, где его зарегистрировать.</li>
					<li>Перечень нужных сценариев — доставка для физлиц, реквизиты для компаний и ИП или оба варианта.</li>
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
				<h2>Проверю оформление заказа и подключу автозаполнение DaData</h2>
				<p>Оставьте контакт и ссылку на магазин. Посмотрю вашу форму заказа и скажу, как подключить подсказки для физлиц, компаний и ИП.</p>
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
