<?php
defined('ABSPATH') || exit;

if (!function_exists('wpds_render_service_template')) {
	function wpds_render_service_template(array $service): void {
		$defaults = [
			'badge' => 'WordPress',
			'title' => get_the_title(),
			'subtitle' => '',
			'price' => 'по оценке задачи',
			'cta' => 'Обсудить задачу',
			'points' => [],
		];
		$service = array_merge($defaults, $service);
		$points = array_values(array_filter((array) $service['points']));
		get_header();
		?>
		<?php require __DIR__ . '/service-lite-styles.php'; ?>
		<main class="wpds-service-lite<?php echo !empty($service['plans']) ? ' wpds-service-lite--plans' : ''; ?>">
			<div class="wpds-service-lite__container">
				<section class="wpds-service-lite__hero">
					<div>
						<div class="wpds-service-lite__badge"><?php echo esc_html($service['badge']); ?></div>
						<h1><?php echo esc_html($service['title']); ?></h1>
						<p class="wpds-service-lite__lead"><?php echo esc_html($service['subtitle']); ?></p>
					</div>
					<aside class="wpds-service-lite__side">
						<p class="wpds-service-lite__label">Стоимость</p>
						<p class="wpds-service-lite__price"><?php echo esc_html($service['price']); ?></p>
						<a class="wpds-service-lite__btn" href="/contacts/"><?php echo esc_html($service['cta']); ?></a>
					</aside>
				</section>

				<?php if (!empty($service['plans'])) : ?>
				<section class="wpds-service-lite__section wpds-service-lite__plans">
					<h2><?php echo esc_html($service['plans_heading']); ?></h2>
					<div class="wpds-service-lite__grid">
						<?php foreach ($service['plans'] as $plan) : ?>
							<div class="wpds-service-lite__card">
								<h3><?php echo esc_html($plan['title']); ?></h3>
								<p class="wpds-service-lite__price"><?php echo esc_html($plan['price']); ?></p>
								<p class="wpds-service-lite__lead"><?php echo esc_html($plan['text']); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</section>
				<?php endif; ?>

				<section class="wpds-service-lite__section">
					<div class="wpds-service-lite__grid">
						<div class="wpds-service-lite__card">
							<h2>Что входит в услугу</h2>
							<ul class="wpds-service-lite__list">
								<?php foreach ($points as $point) : ?>
									<li><?php echo esc_html($point); ?></li>
								<?php endforeach; ?>
								<?php foreach ($service['links'] ?? [] as $path => $label) : ?>
									<li><a href="<?php echo esc_url(wp_make_link_relative(home_url($path))); ?>"><?php echo esc_html($label); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="wpds-service-lite__card">
							<?php if (!empty($service['steps'])) : ?>
								<h2>Как я работаю</h2>
								<ol class="wpds-service-lite__steps">
									<?php foreach ($service['steps'] as $step) : ?>
										<li><?php echo esc_html($step); ?></li>
									<?php endforeach; ?>
								</ol>
							<?php else : ?>
								<h2>Как работаем</h2>
								<ul class="wpds-service-lite__list">
									<li>Разбираю задачу, текущий сайт, ограничения и ожидаемый результат.</li>
									<li>Предлагаю техническое решение, сроки и понятный состав работ.</li>
									<li>Реализую, тестирую на ключевых сценариях и передаю результат.</li>
									<li>Объясняю, как пользоваться решением и что можно развивать дальше.</li>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				</section>

				<?php if (!empty($service['example'])) : ?>
				<section class="wpds-service-lite__section wpds-service-lite__card">
					<h2><?php echo esc_html($service['question']); ?></h2>
					<p class="wpds-service-lite__lead"><?php echo esc_html($service['example']); ?></p>
					<?php if (!empty($service['details'])) : ?>
						<dl class="wpds-service-lite__details">
							<?php foreach ($service['details'] as $label => $detail) : ?>
								<div>
									<dt><?php echo esc_html($label); ?></dt>
									<dd><?php echo esc_html($detail); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
					<ul class="wpds-service-lite__list wpds-service-lite__links">
						<?php foreach ($service['related'] as $path => $label) : ?>
							<li><a href="<?php echo esc_url(wp_make_link_relative(home_url($path))); ?>"><?php echo esc_html($label); ?></a></li>
						<?php endforeach; ?>
						<li><a href="<?php echo esc_url(wp_make_link_relative(home_url('/prices/'))); ?>">Сравнить цены на работы</a></li>
					</ul>
				</section>
				<?php endif; ?>

				<section class="wpds-service-lite__section wpds-service-lite__card">
					<h2><?php echo isset($service['brief']) ? 'Что прислать для оценки?' : esc_html('Нужна услуга «' . $service['title'] . '»?'); ?></h2>
					<p class="wpds-service-lite__lead"><?php echo esc_html($service['brief'] ?? 'Опишите задачу, пришлите ссылку на сайт и желаемый результат — подготовлю план работ и оценку реализации.'); ?></p>
					<p class="wpds-service-lite__action"><a class="wpds-service-lite__btn" href="/contacts/">Получить консультацию</a></p>
				</section>
			</div>
		</main>
		<?php
		get_footer();
	}
}
