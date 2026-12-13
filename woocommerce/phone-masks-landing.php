<?php
defined('ABSPATH') || exit;

$product = $args['product'];
$title = 'Автоматические маски телефонов для WordPress и WooCommerce';
$forms = [
	'Оформление заказа WooCommerce' => 'Маска применяется к полю телефона и повторно подключается, когда форма обновляется без перезагрузки.',
	'Contact Form 7' => 'Форматирование телефона в заявках, заказе звонка и формах расчёта стоимости.',
	'Elementor Forms' => 'Подключение в обычных формах и во всплывающих окнах.',
	'Кастомные формы WordPress' => 'Поддержка телефонных полей type="tel". Для нестандартной разметки проверю подключение при внедрении.',
];
$included = [
	'Лицензия на плагин для вашего сайта.',
	'Установка и настройка на согласованных формах, включая оформление заказа и попапы.',
	'Настройка автоопределения, списка стран или одной маски для вашего региона.',
	'Проверка ввода, вставки номера и отправки формы на компьютере и смартфоне.',
];
$faq = [
	'Нужна ли настройка после установки?' => 'Базовые маски применяются после активации. При внедрении проверю ваши формы, попапы и нужный список стран, а также совместимость с темой.',
	'Работает ли маска в оформлении заказа WooCommerce?' => 'Да. При внедрении проверяю, что маска продолжает работать после обновления полей доставки или оплаты без перезагрузки страницы.',
	'Поддерживаются ли Contact Form 7 и Elementor Forms?' => 'Да. Форматирование можно подключить к обеим системам форм, в том числе если форма открывается во всплывающем окне.',
	'Определяется ли страна автоматически?' => 'Да. Можно использовать автоматический выбор формата и разрешить покупателю выбрать другую страну, если номер отличается от предложенного.',
	'Можно ли оставить только одну страну?' => 'Да. Например, можно зафиксировать маску для России или разрешить выбор только между Россией, Беларусью и Казахстаном.',
	'Поддерживаются ли международные номера?' => 'Да. При вводе номера пользователь может выбрать страну, чтобы увидеть нужный код и формат.',
	'Нужны ли платные API или подписки?' => 'Форматирование работает на вашем сайте и не требует платного API или отдельной подписки.',
	'Подойдёт ли плагин для нестандартных форм?' => 'Поддерживаются поля type="tel". Если ваша форма использует другую разметку или подгружает поля своим способом, проверю её и при необходимости адаптирую привязку.',
];
$telegram_url = add_query_arg('text', rawurlencode('Здравствуйте! Интересуют автоматические маски телефонов для WordPress.'), 'https://t.me/+79250404189');

wp_enqueue_style('wpds-abandoned-cart', get_theme_file_uri('assets/css/abandoned-cart.css'), ['wpds-plugin-landing'], itb_company_asset_version('assets/css/abandoned-cart.css'));
get_header('shop');
do_action('woocommerce_before_single_product');
?>
<main class="pluginLanding acLanding" id="product-<?php echo esc_attr($product->get_id()); ?>">
	<section class="acBand acDark">
		<div class="pluginLanding__container">
			<nav class="pluginBreadcrumbs" aria-label="Хлебные крошки">
				<a href="<?php echo esc_url(home_url('/')); ?>">Главная</a> / <a href="<?php echo esc_url(home_url('/plugins/')); ?>">Плагины</a> / <span aria-current="page">Автоматические маски телефонов</span>
			</nav>
			<div class="<?php echo $args['image_ids'] ? 'acSplit' : ''; ?>">
				<div>
					<h1><?php echo esc_html($title); ?></h1>
					<p class="acPrice">12 000 ₽</p>
					<p>Покажите покупателю нужный формат телефона прямо в форме. Маска автоматически расставит пробелы, скобки и дефисы, а проверка подскажет, если в номере не хватает цифр.</p>
					<ul>
						<li>WooCommerce, Contact Form 7, Elementor Forms и поля type="tel".</li>
						<li>Автоопределение страны или выбор из разрешённого списка.</li>
						<li>Подключение под ключ. Ориентир для стандартных форм — 15–60 минут.</li>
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
			<h2>Как сократить число заявок с неполным телефоном</h2>
			<p>Когда покупатель пропускает цифру или вводит телефон без нужного кода, менеджер может не дозвониться, а доставка или CRM — получить номер в неожиданном формате. Маска задаёт формат при вводе. При подключении проверю, какой номер сохраняется в заявке и поступает в подключённые интеграции.</p>
			<h2>Где работают маски</h2>
			<?php get_template_part('woocommerce/abandoned-cart-cards', null, ['cards' => $forms]); ?>
		</div>
	</section>
	<section class="acBand">
		<div class="pluginLanding__container acSplit">
			<div>
				<h2>Что входит в подключение за 12 000 ₽</h2>
				<ul>
					<?php foreach ($included as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
				</ul>
				<p>Для стандартных форм обычно достаточно 15–60 минут. Срок для нестандартных форм уточню после проверки сайта.</p>
			</div>
			<div>
				<h2>Что понадобится для старта</h2>
				<ol>
					<li>Ссылка на сайт. После согласования работ понадобится временный доступ к админке WordPress.</li>
					<li>Список форм, которые нужно проверить, включая попапы и оформление заказа.</li>
					<li>Страны, для которых нужно принимать номера, и пожелания по автоматическому выбору формата.</li>
				</ol>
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
				<h2>Проверю формы на вашем сайте и настрою маски телефонов</h2>
				<p>Оставьте ссылку на сайт и контакт. Посмотрю, как устроены формы и оформление заказа, и подскажу, какие форматы нужны для ваших покупателей.</p>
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
