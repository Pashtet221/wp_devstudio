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

	.wpds-hivepress .wpds-hp-symbol {
		--wpds-hp-color: #167645;
		--wpds-hp-bg: #e6f7ed;
	}
	.wpds-hivepress .wpds-hp-blue { --wpds-hp-color: #265baa; --wpds-hp-bg: #eaf2ff; }
	.wpds-hivepress h2.wpds-hp-symbol { display: flex; align-items: center; gap: 12px; }
	.wpds-hivepress .wpds-hp-symbol::before {
		content: "";
		width: 44px;
		height: 44px;
		flex: none;
		border-radius: 14px;
		background: var(--wpds-hp-bg) var(--wpds-hp-icon) center / 24px no-repeat;
	}
	.wpds-hivepress .wpds-service-lite__list li.wpds-hp-symbol { padding-left: 46px; }
	.wpds-hivepress .wpds-service-lite__list li.wpds-hp-symbol::before {
		top: 0;
		width: 34px;
		height: 34px;
		background: var(--wpds-hp-bg) var(--wpds-hp-icon) center / 20px no-repeat;
		border-radius: 10px;
	}
	.wpds-hivepress li.wpds-hp-symbol strong { display: block; color: var(--wpds-hp-color); }
	.wpds-hivepress .wpds-hp-hive {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 2 3 7v10l9 5 9-5V7zM3 7l9 5 9-5M12 12v10'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-steps {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 6l2 2 4-5M12 6h9M3 16l2 2 4-5M12 16h9'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-launch {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M8 14l-4-1 4-4h3q4-7 11-7 0 7-7 11v3l-4 4-1-4zM4 17l-2 5 5-2M15 8a1 1 0 1 0 2 0 1 1 0 1 0-2 0'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-code {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M7 7l-5 5 5 5m10-10 5 5-5 5M14 4l-4 16'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-plug {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M8 3v5m8-5v5M5 8h14v3a7 7 0 0 1-14 0zM12 18v4'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-tag {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 3h9l10 10-9 9L3 12zM7 8a1 1 0 1 0 2 0 1 1 0 1 0-2 0'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-case {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 7h18v13H3zM8 7V4h8v3M3 12h18M12 11v3'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-chat {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 4h18v13H9l-6 4zM7 9h10M7 13h6'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-pay {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M2 5h20v14H2zM2 10h20M6 15h4'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-bell {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M4 17h16l-2-4V9a6 6 0 1 0-12 0v4zM10 21h4'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-pin {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 22S4 14 4 10a8 8 0 0 1 16 0c0 4-8 12-8 12ZM9 10a3 3 0 1 0 6 0 3 3 0 1 0-6 0'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-stats {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 3v18h18M8 16v-4m5 4V5m5 11V9'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-lock {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 10h14v11H5zM8 10V7a4 4 0 1 1 8 0v3M12 14v3'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-sync {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 7h18l-4-4M21 17H3l4 4'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-bolt {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2 4 14h7l-1 8 10-13h-7z'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-tune {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23265baa' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 7h4m4 0h10M3 17h10m4 0h4M7 7a2 2 0 1 0 4 0 2 2 0 1 0-4 0m6 10a2 2 0 1 0 4 0 2 2 0 1 0-4 0'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-edit {
		--wpds-hp-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23167645' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 21l5-1L21 7l-4-4L4 16zM14 6l4 4'/%3E%3C/svg%3E");
	}
	.wpds-hivepress .wpds-hp-projects { margin-top: 20px; }
	.wpds-hivepress .wpds-hp-project {
		display: flex;
		flex-direction: column;
		overflow: hidden;
		border: 1px solid #dfeae4;
		border-radius: 18px;
		background: #f8fbf9;
		text-decoration: none;
		color: #46534e;
	}
	.wpds-hivepress .wpds-hp-project:hover,
	.wpds-hivepress .wpds-hp-project:focus-visible { border-color: #167645; }
	.wpds-hivepress .wpds-hp-project img {
		width: 100%;
		height: auto;
		aspect-ratio: 1.84;
		object-fit: cover;
		object-position: top;
		border-bottom: 1px solid #dfeae4;
	}
	.wpds-hivepress .wpds-hp-project h3 { margin: 18px 18px 8px; font-size: 21px; }
	.wpds-hivepress .wpds-hp-project p { margin: 0 18px 16px; line-height: 1.6; }
	.wpds-hivepress .wpds-hp-project span { margin: auto 18px 18px; color: #167645; font-weight: 700; }
	@media (max-width: 600px) {
		.wpds-hivepress h2.wpds-hp-symbol::before { width: 36px; height: 36px; border-radius: 11px; background-size: 21px; }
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
