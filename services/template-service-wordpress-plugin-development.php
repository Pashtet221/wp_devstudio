<?php
/**
 * Template Name: Услуга — Разработка плагинов для WordPress
 * Template Post Type: service
 */

defined('ABSPATH') || exit;

wp_enqueue_style('wpds-store-migration', get_theme_file_uri('assets/css/store-migration.css'), [], itb_company_asset_version('assets/css/store-migration.css'));
wp_enqueue_style('wpds-plugin-service', get_theme_file_uri('assets/css/plugin-service.css'), ['wpds-store-migration'], itb_company_asset_version('assets/css/plugin-service.css'));
wp_enqueue_script('wpds-plugin-service', get_theme_file_uri('assets/js/plugin-service.js'), [], itb_company_asset_version('assets/js/plugin-service.js'), true);

$examples = [
	['Category Discount', 'Скидки по категориям', 'В корзине товары из разных категорий, а скидка нужна только на часть позиций.', 'Меняем количество товаров, добавляем купон и сверяем скидку, налоги и итог в заказе.', '/plugins/category-discount/'],
	['Checkout Rules', 'Правила оформления', 'Для разных покупателей нужны разные условия оформления заказа.', 'Проходим оформление как гость и как клиент. Проверяем доступные варианты оплаты и данные сохранённого заказа.', '/plugins/checkout-rules/'],
	['СДЭК', 'Город доставки', 'Покупатель меняет город, и стоимость доставки нужно пересчитать для нового адреса.', 'Меняем город и пункт выдачи. Сверяем тариф в корзине, на этапе оплаты и в заказе.', '/plugins/avtogorod-dlya-sdek-i-woocommerce/'],
];

$steps = [
	['Фиксируем правила', 'На примере реального заказа разбираем, когда правило должно сработать и какие есть исключения. Согласуем смету и сроки.', 'Краткое ТЗ и список проверок'],
	['Собираю на тестовой копии', 'Устанавливаю модуль на копию сайта с вашей темой и расширениями. На рабочем сайте покупатели продолжают оформлять заказы.', 'Рабочая версия для проверки'],
	['Проверяем вместе', 'Проходим согласованные сценарии, включая ошибки ввода и отмену заказа. Исправляю расхождения с ТЗ.', 'Согласованные результаты приёмки'],
	['Запускаю и передаю', 'Перед установкой проверяю резервную копию. После запуска повторяю ключевой сценарий и показываю, как отключить модуль при необходимости.', 'ZIP-архив и инструкция по настройке и откату'],
];

$questions = [
	['Останется ли сайт рабочим после обновления WooCommerce?', 'Обновление WooCommerce не перезапишет файлы отдельного плагина. Но новая версия может изменить обработку заказа. В инструкции укажу проверенные версии и сценарии, которые стоит повторить на копии перед обновлением.'],
	['Можно доработать чужой плагин?', 'Да, если у него есть подходящие хуки или API. Тогда добавлю функцию отдельным расширением и сохраню возможность обновлять исходный плагин. Если нужных точек подключения нет, предложу варианты и сравню стоимость.'],
	['Что прислать для оценки, если нет ТЗ?', 'Достаточно ссылки на сайт и одного примера. Опишите, что делает покупатель, что происходит сейчас и какой результат нужен. Если уже пробовали готовый плагин, добавьте ссылку на него. Пароли в форме не нужны.'],
	['Что входит в стоимость после запуска?', 'Передам архив и инструкцию. До начала работы согласуем срок исправления ошибок, порядок поддержки и стоимость изменений при обновлении сторонних сервисов.'],
];

get_header();
?>
<main class="wpds-migration plugin-service">
	<section class="wpds-migration__hero" aria-labelledby="plugin-service-title">
		<div class="wpds-migration__wrap">
			<h1 id="plugin-service-title">Разработка плагинов WordPress и WooCommerce на заказ</h1>
			<p>Разработаю плагин с нуля или доработаю существующий. Автоматизирую скидки, доставку и обмен заказами с CRM через API. Для менеджеров могу добавить в админку настройки правил и журнал ошибок.</p>
			<div class="plugin-actions">
				<a class="wpds-migration__button" href="#plugin-request">Получить оценку задачи</a>
				<a class="plugin-secondary" href="#plugin-examples">Посмотреть примеры <span aria-hidden="true">↓</span></a>
			</div>
		</div>
	</section>

	<section class="wpds-migration__wrap plugin-plans" id="plugin-price" aria-label="Тарифы на разработку плагинов">
		<div class="wpds-migration__grid wpds-migration__grid--three">
			<?php foreach (wpds_plugin_plans() as $title => [$price, $label, $items]) : ?>
				<article class="wpds-migration__card plugin-plan">
					<span class="plugin-kicker"><?php echo esc_html($label); ?></span>
					<h2><?php echo esc_html($title); ?></h2>
					<strong>от <?php echo esc_html($price); ?> ₽</strong>
					<ul>
						<?php foreach ($items as $item) : ?>
							<li><?php echo esc_html($item); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="wpds-migration__button" href="#plugin-request" data-plugin-tariff="<?php echo esc_attr($title); ?>">Выбрать тариф<span class="screen-reader-text"> «<?php echo esc_html($title); ?>»</span></a>
					<a class="plugin-plan__telegram"
					   href="<?php echo esc_url(wpds_telegram_url("Здравствуйте! Интересует разработка плагина для WordPress по тарифу «{$title}». Подскажите, что нужно для оценки стоимости и сроков?")); ?>"
					   target="_blank" rel="noopener noreferrer">
						Обсудить в Telegram<span class="screen-reader-text"> тариф «<?php echo esc_html($title); ?>»</span>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
		<p><?php echo esc_html(wpds_price_note()); ?></p>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="plugin-choice">
		<h2 id="plugin-choice">Когда нужен отдельный плагин?</h2>
		<div class="plugin-choices">
			<div><h3>Готовый плагин</h3><p>Если нужное правило уже есть в настройках расширения из каталога WordPress, достаточно проверить совместимость и настроить его. Начну с этого варианта.</p></div>
			<div><h3>Код в functions.php</h3><p>Подходит для мелких изменений отображения в дочерней теме. При смене темы код перестанет работать, а правки в родительской теме могут исчезнуть при обновлении.</p></div>
			<div><h3>Свой плагин</h3><p>Если скидки, оплата или обмен заказами должны сохраниться при смене дизайна, вынесу их в отдельный модуль. Его можно отключить и протестировать независимо от темы.</p></div>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__soft" aria-labelledby="plugin-examples">
		<div class="wpds-migration__wrap">
			<h2 id="plugin-examples">Примеры готовых плагинов</h2>
			<p>В <a href="<?php echo esc_url(home_url('/case/mitkin-muzhskaya-odezhda-woocommerce/')); ?>">магазине MITKIN</a> плагин «Готовые образы» позволяет выбрать размеры вещей в одном окне и пересчитывает скидку при изменении комплекта.</p>
			<div class="wpds-migration__grid wpds-migration__grid--three">
				<?php foreach ($examples as [$name, $title, $problem, $check, $path]) : ?>
					<article class="wpds-migration__card plugin-example">
						<span class="plugin-kicker"><?php echo esc_html($name); ?></span>
						<h3><?php echo esc_html($title); ?></h3>
						<p><?php echo esc_html($problem); ?></p>
						<p><b>Проверка при приёмке.</b> <?php echo esc_html($check); ?></p>
						<a href="<?php echo esc_url(home_url($path)); ?>">Открыть плагин <span aria-hidden="true">↗</span></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap plugin-estimate" aria-labelledby="plugin-estimate">
		<div>
			<h2 id="plugin-estimate">Что влияет на смету</h2>
			<p>В оценку включаю разбор задачи, разработку, проверку на копии и запуск. Чем больше систем меняют один заказ, тем больше сочетаний нужно проверить.</p>
			<p>Например, вывести артикул в письме можно одним действием. Для скидки по роли покупателя придётся учесть купоны, пересчёт налогов и возвраты.</p>
		</div>
		<ul>
			<li><b>Тема и конструкторы.</b> Проверю, какие шаблоны магазина изменены и где они переопределяют стандартное поведение.</li>
			<li><b>Кеш и корзина.</b> Проверю, обновляются ли сумма и содержимое мини-корзины после изменения заказа.</li>
			<li><b>HPOS и Checkout Blocks.</b> Уточню, как хранятся заказы и используется ли блочное оформление. Для него нужны отдельные точки подключения.</li>
			<li><b>Внешние API.</b> Для 1С, МойСклада или CRM учту лимиты запросов, повторные вебхуки и восстановление обмена после сбоя.</li>
		</ul>
	</section>

	<section class="wpds-migration__section wpds-migration__soft" aria-labelledby="plugin-process">
		<div class="wpds-migration__wrap">
			<h2 id="plugin-process">Как проходит разработка</h2>
			<ol class="wpds-migration__grid plugin-process">
				<?php foreach ($steps as $i => [$title, $text, $result]) : ?>
					<li class="wpds-migration__card">
						<h3><span aria-hidden="true"><?php echo $i + 1; ?></span><?php echo esc_html($title); ?></h3>
						<p><?php echo esc_html($text); ?></p>
						<p><b><?php echo esc_html($result); ?></b></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__wrap" aria-labelledby="plugin-faq">
		<h2 id="plugin-faq">Частые вопросы</h2>
		<div class="wpds-migration__faq">
			<?php foreach ($questions as [$question, $answer]) : ?>
				<details><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="wpds-migration__section wpds-migration__request" id="plugin-request" aria-labelledby="plugin-request-title">
		<div class="wpds-migration__wrap wpds-migration__grid">
			<div>
				<h2 id="plugin-request-title">Оценить разработку плагина</h2>
				<p>Пришлите адрес сайта и в одном-двух предложениях опишите, что должно измениться. Если нужно доработать готовый модуль, добавьте ссылку на него.</p>
				<p>Оставьте имя пользователя в Telegram или выберите другой способ связи. Предложу подходящий вариант и назову стоимость и сроки.</p>
				<a href="<?php echo esc_url(wpds_telegram_url()); ?>">Написать в Telegram ↗</a>
			</div>
			<div class="wpds-migration__form">
				<?php echo do_shortcode('[smart_contact_form plugin_brief="yes" show_site_url="yes" task_placeholder="Например, оптовикам нужна скидка 10% на обувь. Сейчас она применяется ко всей корзине."]'); ?>
			</div>
		</div>
	</section>

	<div class="wpds-migration__wrap">
		<?php echo do_shortcode('[gl_related_blog_slider title="Статьи о разработке плагинов"]'); ?>
	</div>
</main>
<?php get_footer(); ?>
