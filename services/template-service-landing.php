<?php
/*
Template Name: Услуга — Разработка лендингов на WordPress
Template Post Type: service
*/
defined('ABSPATH') || exit;

$telegram = 'https://t.me/+79250404189';
$whatsapp = 'https://wa.me/79250404189';
$scenarios = [
	['Запуск рекламы', 'Посетитель видит предложение из объявления Яндекс Директа сразу после перехода. Оптимизирую изображения и скрипты, чтобы ему не пришлось ждать загрузки страницы.'],
	['Проверка спроса', 'Собираю короткую страницу для нового продукта. По заявкам и целям в Метрике можно оценить спрос до вложений в большой сайт.'],
	['Переезд с Tilda или Wix', 'Переношу сайт на ваш хостинг. Код и данные остаются у вас, ежемесячная подписка на конструктор больше не нужна.'],
	['Продажа услуги или мероприятия', 'Показываю программу, условия и цену, отвечаю на частые вопросы. Веду посетителя к одному действию — заявке, звонку или покупке.'],
];

$features = [
	['Анализ и прототип', 'Изучаю конкурентов и вопросы ваших клиентов. В прототипе показываю, где разместить предложение, кейсы, ответы на возражения и форму.'],
	['Дизайн в Figma', 'Создаю макеты в стиле вашего бренда для компьютера и смартфона. Согласуем типографику, иллюстрации и навигацию.'],
	['Адаптивная вёрстка', 'Пишу семантический HTML, CSS и JavaScript. Проверяю вёрстку в разных браузерах и добавляю плавные анимации.'],
	['WordPress и ACF', 'Настраиваю поля для заголовков, цен, фотографий и контактов. Менять их можно в админке без правок кода.'],
	['Формы и интеграции', 'Подключаю маски телефонов и защиту от спама. Настраиваю отправку заявок на почту, в Telegram, Битрикс24, amoCRM или МойСклад.'],
	['SEO и аналитика', 'Настраиваю адреса страниц, метатеги, микроразметку, robots.txt и sitemap.xml. Подключаю Яндекс Метрику и разделяю цели кликов и принятых заявок.'],
];

$platforms = [
	['Для развития проекта', 'Своя тема WordPress', 'Дизайн и интеграции под вашу задачу. Контент редактируется через ACF. Понадобятся домен и хостинг, а для изменения структуры может потребоваться разработчик.'],
	['Для быстрой проверки идеи', 'Tilda или Wix', 'Страницу можно собрать из готовых блоков самостоятельно. Возможности экспорта, подключения домена и интеграций зависят от платформы и тарифа.'],
	['Для самостоятельной сборки', 'WordPress с Elementor', 'Можно менять расположение блоков в визуальном редакторе. При добавлении виджетов и расширений важно следить за весом страницы и совместимостью обновлений.'],
];

$steps = [
	['Брифинг и оценка', '1 день', 'Обсуждаем задачу в Telegram или WhatsApp, фиксируем стоимость и сроки.'],
	['Прототип и дизайн', '2–4 дня', 'Согласуем структуру и макеты в Figma для компьютера и смартфона.'],
	['Вёрстка и разработка', '3–5 дней', 'Переношу макет в код, создаю тему WordPress и настраиваю поля в админке.'],
	['Интеграции и тестирование', '1–2 дня', 'Связываю формы с почтой, Telegram или CRM. Проверяю цели Метрики, браузеры и мобильные устройства.'],
	['Запуск и передача', '1 день', 'Переношу сайт на ваш хостинг, подключаю SSL и записываю короткую видеоинструкцию.'],
];

$tariffs = [
	['Быстрый старт', '5–7 дней', 'от 30 000 ₽', ['До 5–6 блоков', 'Адаптация для смартфонов', 'Своя тема WordPress и ACF', 'Заявки на почту и в Telegram', 'Базовая настройка Метрики']],
	['Оптимальный', 'ХИТ · 7–12 дней', 'По расчёту', ['Структура и дизайн в Figma', 'До 8–10 экранов с квизом, калькулятором или отзывами', 'Адаптивная вёрстка и анимации', 'Интеграция с amoCRM или Битрикс24', 'Базовое SEO и оптимизация скорости']],
	['Сложный лендинг под ключ', 'От 14 дней', 'Индивидуально', ['Нестандартные модули и калькуляторы', 'Версии для разных языков или городов', 'Онлайн-оплата через ЮKassa или СБП', 'Сквозная аналитика']],
];

$questions = [
	['Смогу ли я сам менять тексты и цены после сдачи сайта?', 'Да. Все тексты, заголовки, цены и фотографии выводятся через удобные поля (ACF). Вы сможете редактировать их за пару кликов, как в обычном документе.'],
	['Нужно ли мне покупать хостинг и домен заранее?', 'Не обязательно. Я помогу подобрать надёжный хостинг (например, Beget) и домен, а также полностью возьму на себя их настройку и привязку SSL-сертификата.'],
	['Что если мне потом понадобится добавить новые разделы или превратить лендинг в многостраничный сайт?', 'Так как сайт работает на чистой теме WordPress, его легко масштабировать. В любой момент можно добавить блог, каталог услуг, новые посадочные страницы или интернет-магазин на WooCommerce.'],
	['Как происходит оплата?', 'Работаю официально по статусу самозанятого с выдачей чеков (или по договору). Стандартная схема — 50% предоплата перед стартом и 50% после полной проверки готового сайта на тестовом домене.'],
];

get_header();
require __DIR__ . '/service-page-styles.php';
?>
<style>
	.gl-landing [id^="landing-"] { scroll-margin-top: 110px; }
	.gl-landing .gl-service-title { font-size: clamp(29px, 3.8vw, 52px); overflow-wrap: anywhere; }
	.gl-landing .gl-service-hero__side { background: #102e24; justify-content: center; }
	.gl-landing .gl-service-side__price { color: #fff; font-size: clamp(32px, 4vw, 48px); }
	.gl-landing .gl-service-side__label { color: #97f4b2; }
	.gl-landing .gl-service-side__text { color: #e4ece6; }
	.gl-landing .gl-service-btn--primary { background: #157841; color: white; }
	.gl-landing .gl-service-btn--primary:hover { background: #0c5d31; }
	.gl-landing .gl-service-btn--secondary { background: white; color: #125631; }
	.gl-landing .gl-service-steps { grid-template-columns: repeat(auto-fit,minmax(min(205px,100%),1fr)); }
	.gl-landing .landing-plan { display: flex; flex-direction: column; gap: 16px; }
	.gl-landing .landing-plan h3 { margin: 0; }
	.gl-landing .landing-plan strong { font-size: 24px; }
	.gl-landing .landing-plan a { margin-top: auto; }
	.gl-landing .landing-featured { border: 2px solid #198246; background: #eefff3; }
	.gl-landing .landing-note { margin: 20px 0; line-height: 1.65; }
	.gl-landing summary { cursor: pointer; font-size: 18px; font-weight: 650; line-height: 1.45; }
	.gl-landing details[open] summary { margin-bottom: 12px; }
	.gl-landing .gl-service-cta__box { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 32px; color: #fff; }
	.gl-landing .landing-form h3 { margin: 0 0 10px; font-size: 24px; color: #fff; }
	.gl-landing .landing-form a { color: inherit; }
	.gl-landing .landing-form .contactField__input { min-width: 0; width: 100%; }
	@media (max-width: 980px) {
		.gl-landing .gl-service-cta__box, .gl-landing .gl-service-hero__grid { grid-template-columns: minmax(0,1fr); }
	}
	@media (min-width: 768px) and (max-width: 1100px) {
		.gl-landing .gl-service-grid-3 > :last-child { grid-column: 1 / -1; }
	}
</style>
<main class="gl-service-page gl-landing">
	<section class="gl-service-hero">
		<div class="gl-service-container">
			<div class="gl-service-hero__grid">
				<div class="gl-service-hero__main">
					<div class="gl-service-pill">Лендинги на WordPress</div>
					<h1 class="gl-service-title"><?php wpds_service_heading('Разработка', ' лендингов на WordPress'); ?></h1>
					<p class="gl-service-subtitle">Создаю быстрые одностраничные сайты для Яндекс Директа и SEO. Продумываю путь от первого экрана до заявки на смартфоне и компьютере. Пишу лёгкую тему WordPress без Elementor и готовых шаблонов.</p>
					<ul class="gl-service-points">
						<li>Цель по скорости — загрузка менее чем за секунду</li>
						<li>Адаптация под разные экраны и браузеры</li>
						<li>Редактирование текстов и цен в админке</li>
					</ul>
					<div class="gl-service-actions">
						<a class="gl-service-btn gl-service-btn--primary" href="<?php echo esc_url($telegram); ?>">Обсудить проект в Telegram</a>
						<a class="gl-service-btn gl-service-btn--secondary" href="#landing-price">Рассчитать стоимость</a>
					</div>
				</div>
				<aside class="gl-service-hero__side">
					<p class="gl-service-side__label">Стоимость разработки</p>
					<p class="gl-service-side__price"><?php echo esc_html($tariffs[0][2]); ?></p>
					<p class="gl-service-side__text">За <?php echo esc_html($tariffs[0][1]); ?> подготовлю лендинг для запуска рекламы по тарифу «Быстрый старт».</p>
					<p class="gl-service-side__text">Для точной оценки пришлите описание продукта, примерный объём страницы и список интеграций.</p>
					<a class="gl-service-btn gl-service-btn--secondary" href="#landing-request">Получить оценку проекта</a>
				</aside>
			</div>
		</div>
	</section>

	<div class="gl-service-container">
		<?php foreach ([
			'Почему бизнес выбирает лендинги на чистом коде' => $scenarios,
			'Всё необходимое для запуска и стабильной работы' => $features,
		] as $heading => $cards) : ?>
			<section class="gl-service-section">
				<div class="gl-service-head"><h2><?php echo esc_html($heading); ?></h2></div>
				<div class="gl-service-grid-2">
					<?php foreach ($cards as [$title, $description]) : ?>
						<div class="gl-service-card">
							<h3><?php echo esc_html($title); ?></h3>
							<p><?php echo esc_html($description); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>

		<section class="gl-service-section">
			<div class="gl-service-head"><h2>Какой подход выбрать для одностраничного сайта</h2></div>
			<div class="gl-service-grid-3">
				<?php foreach ($platforms as [$purpose, $platform, $description]) : ?>
					<div class="gl-service-card">
						<div class="gl-service-head__eyebrow"><?php echo esc_html($purpose); ?></div>
						<h3><?php echo esc_html($platform); ?></h3>
						<p><?php echo esc_html($description); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="gl-service-section">
			<div class="gl-service-head"><h2>Как создаём ваш лендинг от идеи до первых заявок</h2></div>
			<div class="gl-service-steps">
				<?php foreach ($steps as $index => [$title, $duration, $description]) : ?>
					<div class="gl-service-step">
						<span class="gl-service-step__num"><?php echo (int) $index + 1; ?></span>
						<h3><?php echo esc_html($title); ?></h3>
						<strong><?php echo esc_html($duration); ?></strong>
						<p><?php echo esc_html($description); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="gl-service-section" id="landing-price">
			<div class="gl-service-head"><h2>Прозрачные тарифы без скрытых доплат</h2></div>
			<div class="gl-service-grid-3">
				<?php foreach ($tariffs as $index => [$title, $duration, $price, $items]) : ?>
					<div class="gl-service-card landing-plan<?php echo $index === 1 ? ' landing-featured' : ''; ?>">
						<div class="gl-service-head__eyebrow"><?php echo esc_html($duration); ?></div>
						<h3><?php echo esc_html($title); ?></h3>
						<strong><?php echo esc_html($price); ?></strong>
						<ul class="gl-service-list">
							<?php foreach ($items as $item) : ?>
								<li><?php echo esc_html($item); ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="gl-service-btn gl-service-btn--primary" href="#landing-request">Обсудить тариф</a>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="landing-note">Согласуем состав работ и зафиксируем цену до старта.</p>
		</section>

		<section class="gl-service-section" id="service-faq">
			<div class="gl-service-head"><h2>Частые вопросы</h2></div>
			<div class="gl-service-faq">
				<?php foreach ($questions as [$question, $answer]) : ?>
					<details class="gl-service-faq__item">
						<summary><?php echo esc_html($question); ?></summary>
						<p><?php echo esc_html($answer); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="gl-service-cta" id="landing-request">
			<div class="gl-service-cta__box">
				<div>
					<h2>Готовы запустить лендинг, который будет приносить заявки?</h2>
					<p>Напишите мне в Telegram или WhatsApp. Сегодня обсудим задачу, наметим структуру и оценим стоимость и сроки.</p>
					<div class="gl-service-actions">
						<a class="gl-service-btn gl-service-btn--primary" href="<?php echo esc_url($telegram); ?>">Написать в Telegram</a>
						<a class="gl-service-btn gl-service-btn--secondary" href="<?php echo esc_url($whatsapp); ?>">Написать в WhatsApp</a>
					</div>
				</div>
				<div class="landing-form">
					<h3>Оставьте заявку на разработку</h3>
					<p class="landing-note">Отвечу в течение пары часов.</p>
					<?php echo do_shortcode('[smart_contact_form show_site_url="yes" task_placeholder="Расскажите о продукте, сроках и нужных интеграциях. Если выбрали тариф, укажите его название."]'); ?>
				</div>
			</div>
		</section>
		<?php
		echo do_shortcode('[gl_related_cases_slider]');
		echo do_shortcode('[gl_related_services_slider]');
		echo do_shortcode('[gl_related_blog_slider title="Полезные статьи о WordPress" button_text="Смотреть статьи" button_url="/blog/"]');
		?>
	</div>
</main>
<?php get_footer(); ?>
