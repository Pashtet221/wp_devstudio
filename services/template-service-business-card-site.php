<?php
/*
Template Name: Услуга — Сайт-визитка
Template Post Type: service
*/
defined('ABSPATH') || exit;

// A manually selected template takes precedence over single-service-{slug}.php.
if (get_post_field('post_name', get_queried_object_id()) === 'razrabotka-lendingov-na-wordpress') {
	require __DIR__ . '/template-service-landing.php';
	return;
}

get_header();
?>

<?php require __DIR__ . '/service-page-styles.php'; ?>

<main class="gl-service-page">
	<section class="gl-service-hero">
		<div class="gl-service-container">
			<div class="gl-service-hero__grid">
				<div class="gl-service-hero__main">
					<div class="gl-service-pill">Сайты на WordPress</div>
					<h1 class="gl-service-title"><?php wpds_service_heading('Разработка сайта-визитки'); ?></h1>
					<p class="gl-service-subtitle">
						Создание сайта-визитки на WordPress для бизнеса, услуг, личного бренда или компании.
						Делаю аккуратные и современные сайты, которые помогают представить компанию, показать преимущества,
						услуги, кейсы и контакты в понятной и продающей форме.
					</p>

					<ul class="gl-service-points">
						<li>Современная структура под услуги, компанию или специалиста</li>
						<li>Адаптивный сайт, который хорошо выглядит на телефоне и на компьютере</li>
						<li>Блоки преимуществ, услуг, кейсов, отзывов и контактов</li>
						<li>WordPress-админка для удобного редактирования контента</li>
					</ul>

					<div class="gl-service-actions">
						<a class="gl-service-btn gl-service-btn--primary" href="/contacts/">Обсудить сайт-визитку</a>
						<a class="gl-service-btn gl-service-btn--secondary" href="#service-faq">Частые вопросы</a>
					</div>
				</div>

				<div class="gl-service-hero__side">
					<p class="gl-service-side__label">Стоимость</p>
					<p class="gl-service-side__price">от 45 000 ₽</p>
					<p class="gl-service-side__text">
						Финальная стоимость зависит от количества блоков, страниц, сложности дизайна,
						контента и дополнительных функций.
					</p>

					<ul class="gl-service-side__list">
						<li>Подходит для компании, специалиста, услуг или небольшого бренда</li>
						<li>WordPress-сайт с возможностью дальнейшего развития</li>
						<li>Понятная структура для клиента и удобная админка для вас</li>
						<li>Можно расширить до корпоративного сайта или лендинга с доп. блоками</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="gl-service-section">
		<div class="gl-service-container">
			<div class="gl-service-head">
				<div class="gl-service-head__eyebrow">Что входит</div>
				<h2>Сайт-визитка, который помогает нормально представить бизнес и получить заявку</h2>
				<p>
					Сайт-визитка нужен, когда важно быстро и понятно рассказать о компании, услугах,
					формате работы, преимуществах и способах связи. Такой сайт помогает повысить доверие,
					собрать заявки и дать клиенту удобную точку входа в ваш бизнес.
				</p>
			</div>

			<div class="gl-service-grid-3">
				<div class="gl-service-card">
					<h3>Главная и структура</h3>
					<p>
						Разработка главной страницы, первого экрана, блоков о компании, услугах,
						преимуществах, кейсах, отзывах, FAQ и контактах в логичной последовательности.
					</p>
				</div>

				<div class="gl-service-card">
					<h3>Дизайн и адаптивность</h3>
					<p>
						Аккуратная современная верстка под ваш стиль, корректное отображение на телефоне,
						планшете и компьютере, а также удобное восприятие информации.
					</p>
				</div>

				<div class="gl-service-card">
					<h3>Контент и управление</h3>
					<p>
						Сайт на WordPress, чтобы вы могли редактировать тексты, изображения и базовые блоки
						без сложной технической работы и постоянного обращения к разработчику.
					</p>
				</div>
			</div>
		</div>
	</section>

	<section class="gl-service-section">
		<div class="gl-service-container">
			<div class="gl-service-head">
				<div class="gl-service-head__eyebrow">Что входит в стоимость</div>
				<h2>Базовый состав работ по сайту-визитке</h2>
				<p>
					Ниже — типовой набор работ, который входит в создание сайта-визитки.
					Если нужен расширенный функционал, дополнительные страницы или нестандартные блоки,
					это можно добавить отдельно.
				</p>
			</div>

			<div class="gl-service-grid-2">
				<div class="gl-service-card">
					<h3>Основная часть сайта</h3>
					<ul class="gl-service-list">
						<li>Установка и настройка WordPress</li>
						<li>Главная страница сайта-визитки</li>
						<li>Страница контактов</li>
						<li>Форма обратной связи</li>
						<li>Базовая адаптивность под мобильные устройства</li>
					</ul>
				</div>

				<div class="gl-service-card">
					<h3>Контент и блоки</h3>
					<ul class="gl-service-list">
						<li>Блок о компании или специалисте</li>
						<li>Блок услуг или направлений работы</li>
						<li>Преимущества, кейсы или отзывы</li>
						<li>CTA-блоки для заявок и связи</li>
						<li>Подготовка к дальнейшему расширению сайта</li>
					</ul>
				</div>
			</div>

			<div class="gl-service-includes-note">
				<p>
					Если нужен блог, дополнительные страницы услуг, сложные формы, мультиязычность,
					интеграции или нестандартная логика — это рассчитывается отдельно после разбора проекта.
				</p>
			</div>
		</div>
	</section>

	<section class="gl-service-section">
		<div class="gl-service-container">
			<div class="gl-service-head">
				<div class="gl-service-head__eyebrow">Когда подходит</div>
				<h2>В каких случаях сайт-визитка — правильное решение</h2>
			</div>

			<div class="gl-service-grid-2">
				<div class="gl-service-card">
					<ul class="gl-service-list">
						<li>Нужно быстро и понятно представить компанию или услуги</li>
						<li>Нужен аккуратный сайт без сложного каталога и магазина</li>
						<li>Важно повысить доверие и показать портфолио, опыт или кейсы</li>
						<li>Нужен сайт для заявок, звонков и связи с клиентами</li>
					</ul>
				</div>

				<div class="gl-service-card">
					<ul class="gl-service-list">
						<li>Нужен сайт для специалиста, студии, компании или локального бизнеса</li>
						<li>Нужна база для дальнейшего расширения проекта</li>
						<li>Нужен современный сайт вместо устаревшей страницы или соцсетей</li>
						<li>Важно, чтобы сайт был удобен и для клиента, и для владельца</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="gl-service-section">
		<div class="gl-service-container">
			<div class="gl-service-head">
				<div class="gl-service-head__eyebrow">Этапы работы</div>
				<h2>Как проходит разработка сайта-визитки</h2>
				<p>
					Сначала определяем задачу сайта, структуру и ключевые блоки.
					После этого собираю сайт на WordPress, оформляю страницы, подключаю формы и
					проверяю итоговый результат перед запуском.
				</p>
			</div>

			<div class="gl-service-steps">
				<div class="gl-service-step">
					<div class="gl-service-step__num">01</div>
					<h3>Разбор задачи</h3>
					<p>Определяю, для кого сайт, какие услуги нужно показать и какое действие должен сделать посетитель.</p>
				</div>

				<div class="gl-service-step">
					<div class="gl-service-step__num">02</div>
					<h3>Структура и контент</h3>
					<p>Продумываю блоки, последовательность информации, CTA и общую логику страницы или небольшого сайта.</p>
				</div>

				<div class="gl-service-step">
					<div class="gl-service-step__num">03</div>
					<h3>Сборка сайта</h3>
					<p>Верстаю и настраиваю сайт на WordPress, подключаю формы, блоки и основные страницы.</p>
				</div>

				<div class="gl-service-step">
					<div class="gl-service-step__num">04</div>
					<h3>Проверка и запуск</h3>
					<p>Проверяю отображение, адаптивность, работу форм и общий вид сайта перед публикацией.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="gl-service-section" id="service-faq">
		<div class="gl-service-container">
			<div class="gl-service-head">
				<div class="gl-service-head__eyebrow">FAQ</div>
				<h2>Частые вопросы по сайту-визитке</h2>
			</div>

			<div class="gl-service-faq">
				<div class="gl-service-faq__item">
					<h3>Чем сайт-визитка отличается от лендинга?</h3>
					<p>
						Сайт-визитка обычно более универсален: он может включать несколько страниц,
						информацию о компании, услугах, кейсах, контактах и быть базой для дальнейшего роста.
						Лендинг чаще строится под одну конкретную цель или оффер.
					</p>
				</div>

				<div class="gl-service-faq__item">
					<h3>Можно ли потом расширить сайт-визитку?</h3>
					<p>
						Да, на WordPress сайт-визитку можно развивать дальше: добавлять страницы услуг,
						блог, кейсы, формы, дополнительные секции и другой функционал.
					</p>
				</div>

				<div class="gl-service-faq__item">
					<h3>Сколько стоит сайт-визитка?</h3>
					<p>
						Стоимость зависит от количества страниц, блоков, сложности дизайна и состава работ.
						Если нужен базовый сайт для презентации услуг, цена обычно ниже, чем у корпоративного сайта или магазина.
					</p>
				</div>

				<div class="gl-service-faq__item">
					<h3>Смогу ли я сам менять тексты и изображения?</h3>
					<p>
						Да, сайт делается на WordPress, поэтому тексты, изображения и часть контента
						можно будет редактировать через админку.
					</p>
				</div>
			</div>

			<div class="gl-service-cta">
				<div class="gl-service-cta__box">
					<h2>Нужен аккуратный сайт-визитка, который будет вызывать доверие и приводить заявки?</h2>
					<p>
						Опишите, чем вы занимаетесь, какие услуги нужно показать и что должно быть на сайте.
						Я предложу структуру, формат реализации и скажу, как лучше собрать сайт на WordPress под вашу задачу.
					</p>

					<div class="gl-service-actions">
						<a class="gl-service-btn gl-service-btn--primary" href="/contacts/">Обсудить проект</a>
						<a class="gl-service-btn gl-service-btn--secondary" href="/services/">Все услуги</a>
					</div>
				</div>

				<?php echo do_shortcode('[gl_related_cases_slider]'); ?>

				<?php echo do_shortcode('[gl_related_services_slider]'); ?>

				<?php echo do_shortcode('[gl_related_blog_slider title="Полезные статьи по сайтам на WordPress" button_text="Смотреть статьи" button_url="/blog/"]'); ?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>