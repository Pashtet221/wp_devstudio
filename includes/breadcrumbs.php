<?php
/**
 * Breadcrumb trail for templates using the shared site header.
 */

defined('ABSPATH') || exit;

if (is_front_page() || is_page_template('construction.php') || (function_exists('is_woocommerce') && is_woocommerce())) {
	return;
}

$crumbs = [['Главная', home_url('/')]];
$services_url = get_post_type_archive_link('service') ?: home_url('/services/');
$blog_id = (int) get_option('page_for_posts');
$blog_url = ($blog_id ? get_permalink($blog_id) : false) ?: home_url('/blog/');
$title = '';

if (is_post_type_archive('service')) {
	$title = 'Услуги';
} elseif (is_post_type_archive('case') || is_page_template('page-cases.php')) {
	$title = 'Кейсы';
} elseif (is_home()) {
	$title = 'Блог';
} elseif (is_singular()) {
	$post_id = get_queried_object_id();
	$template = get_page_template_slug($post_id);
	$title = get_the_title($post_id);

	if (is_singular('service') || ($template && (strpos($template, 'services/') === 0 || $template === 'page-service.php'))) {
		$crumbs[] = ['Услуги', $services_url];
	} elseif (is_singular('case')) {
		$crumbs[] = ['Кейсы', home_url('/cases/')];
	} elseif (is_singular('post')) {
		$crumbs[] = ['Блог', $blog_url];
	} elseif (is_page()) {
		$front_id = (int) get_option('page_on_front');
		foreach (array_reverse(get_post_ancestors($post_id)) as $ancestor_id) {
			if ($front_id !== $ancestor_id && get_post_status($ancestor_id) === 'publish') {
				$crumbs[] = [get_the_title($ancestor_id), get_permalink($ancestor_id)];
			}
		}
	}
} elseif (is_category() || is_tag() || is_tax()) {
	$term = get_queried_object();

	if ($term instanceof WP_Term) {
		$title = $term->name;
		if (is_category() || is_tag()) {
			$crumbs[] = ['Блог', $blog_url];
		} elseif (is_tax('service_category')) {
			$crumbs[] = ['Услуги', $services_url];
		}

		foreach (array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy')) as $ancestor_id) {
			$ancestor = get_term($ancestor_id, $term->taxonomy);
			if ($ancestor instanceof WP_Term) {
				$url = get_term_link($ancestor);
				if (!is_wp_error($url)) {
					$crumbs[] = [$ancestor->name, $url];
				}
			}
		}
	}
} elseif (is_search()) {
	$title = sprintf('Поиск: %s', get_search_query(false));
} elseif (is_archive()) {
	if (is_author() || is_date()) {
		$crumbs[] = ['Блог', $blog_url];
	}
	$title = wp_strip_all_tags(get_the_archive_title());
}

if ($title === '') {
	return;
}

$crumbs[] = [$title, ''];
?>
<nav class="wpds-breadcrumbs" aria-label="Хлебные крошки">
	<ol class="wpds-header__container">
		<?php foreach ($crumbs as [$label, $url]) : ?>
			<li>
				<?php if ($url) : ?>
					<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html($label); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
