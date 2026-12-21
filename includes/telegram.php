<?php
defined('ABSPATH') || exit;

const WPDS_TELEGRAM_URL = 'https://t.me/wp_devstudio';

/** The queried page stays the same inside related posts and footer loops. */
function wpds_telegram_url(?string $message = null): string {
    if ($message === null && is_singular()) {
        $id = get_queried_object_id();
        $template = (string) get_page_template_slug($id);
        if (is_singular('service') || $template === 'page-service.php' || strpos($template, 'services/') === 0) {
            $title = html_entity_decode(wp_strip_all_tags(get_the_title($id)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $title = preg_replace('/\s+/u', ' ', $title);
            // Omit prices and promotional suffixes while keeping names like 1С-Битрикс.
            $title = preg_replace('/ (?:[—–|] .*|от [0-9].*|с чистым кодом и высокой конверсией)$/u', '', $title);
            $title = str_replace('Разработка продающих лендингов', 'Разработка лендингов', $title);
            $topic = mb_strtolower(mb_substr($title, 0, 1)) . mb_substr($title, 1);
            $message = 'Здравствуйте! Интересует ' . (rtrim($topic, '.!? ') ?: 'разработка сайта') . '.';
        }
    }

    return WPDS_TELEGRAM_URL . ($message ? '?text=' . rawurlencode($message) : '');
}
