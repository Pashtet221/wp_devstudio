<?php
defined('ABSPATH') || exit;
get_header();
require __DIR__ . '/services/service-lite-styles.php';
?>
<style>
	.wpds-hivepress { overflow-wrap: anywhere; }
	.wpds-hivepress :is(.wpds-service-lite__hero, .wpds-service-lite__grid) > * { min-width: 0; }
	.wpds-hivepress .wpds-service-lite__lead + .wpds-service-lite__list { margin-top: 18px; }
	.wpds-hivepress .wpds-service-lite__list strong { color: #155e39; }
	.wpds-hivepress .wpds-service-lite__btn { max-width: 100%; text-align: center; }
	@media (max-width: 600px) {
		.wpds-hivepress { padding: 28px 14px 52px; }
		.wpds-hivepress :is(.wpds-service-lite__hero,.wpds-service-lite__card,.wpds-service-lite__side) { padding: 18px; }
		.wpds-hivepress h1 { font-size: clamp(24px, 7vw, 32px); line-height: 1.15; }
		.wpds-hivepress .wpds-service-lite__card h2 { font-size: 22px; line-height: 1.2; }
		.wpds-hivepress .wpds-service-lite__lead { font-size: 16px; }
		.wpds-hivepress .wpds-service-lite__grid { gap: 14px; }
	}
</style>
<main class="wpds-service-lite wpds-hivepress">
	<div class="wpds-service-lite__container">
		<?php while (have_posts()) : the_post(); ?>
			<?php the_content(); ?>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
