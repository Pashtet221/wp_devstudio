<?php
// wp eval-file, one isolated staging record per invocation.
defined('WP_CLI') && WP_CLI || exit;
$require = static function ($ok, $what) {
    if (!$ok) {
        WP_CLI::error("SEO check failed: $what");
    }
};
$home = untrailingslashit(home_url());
$live = 'https://wpdevstudio.ru';
$require(wp_get_environment_type() === 'staging' && !is_multisite()
    && $home === getenv('SEO_STAGE') && $home === untrailingslashit(site_url())
    && preg_match('~^https://[a-z0-9.-]+$~i', $home)
    && !in_array(strtolower(trim(wp_parse_url($home, PHP_URL_HOST), '.')), ['wpdevstudio.ru', 'www.wpdevstudio.ru'], true)
    && (string) get_option('blog_public') === '0', 'isolated non-indexed staging only');
$require(defined('DB_NAME') && defined('DB_HOST') && DB_NAME === getenv('SEO_STAGE_DB')
    && DB_HOST === getenv('SEO_STAGE_HOST'), 'staging DB name / host');
if (($args[0] ?? '') === 'guard') {
    WP_CLI::success("Staging target $home");
    return;
}
$require(defined('RANK_MATH_VERSION') && defined('RANK_MATH_PRO_VERSION')
    && get_option('show_on_front') === 'page' && (int) get_option('page_on_front') === 629, 'Rank Math Pro / homepage');
$root = getenv('SEO_ROOT');
$before = json_decode(file_get_contents("$root/reports/seo-before.json"), true);
$mode = $args[0] ?? '';
$id = $args[1] ?? '';
$require(isset($before[$id]) && in_array($mode, ['check','apply','verify'], true), 'mode / ID');
$b = $before[$id];
$require($mode !== 'apply' || ((string) $id !== '429' && getenv('SEO_APPROVE') === (string) $id
    && current_user_can('manage_options') && current_user_can('edit_post', $id)), 'approval / permissions / 429 blocked');
$read = static function ($kind) use ($root, $id, $b, $require) {
    $file = "$root/codex/updates/search/$id-$kind.json";
    $raw = file_get_contents($file);
    $require($raw !== false && hash('sha256', $raw) === $b[$kind.'_file'], $file);
    return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
};
$seo = $read('seo');
$article = isset($b['content_file']) ? $read('content') : null;
if ($article) {
    $article['content'] = str_replace($live.'/', $home.'/', $article['content']);
    $require(serialize_blocks(parse_blocks($article['content'])) === $article['content'], 'block round trip');
}
$keys = ['seo_title'=>'rank_math_title', 'meta_description'=>'rank_math_description'];
$check = static function ($after) use ($id, $home, $live, $b, $keys, $article, $seo, $require) {
    $p = get_post($id);
    $require($p && $p->post_type === $b['post_type'] && $p->post_status === 'publish'
        && $p->post_name === $b['slug'] && (int) get_post_thumbnail_id($id) === $b['featured_media']
        && get_permalink($p) === str_replace($live, $home, $b['url']), 'identity / permalink / thumbnail');
    if ($after && $article) {
        $require($p->post_title === $article['title'] && $p->post_content === $article['content'], 'article');
    } else {
        $content = str_replace($home.'/', $live.'/', $p->post_content);
        $require($p->post_title === $b['title'] && $p->post_modified === str_replace('T',' ',substr($b['modified'],0,19))
            && hash('sha256', $content) === $b['content_sha256'], 'source changed');
    }
    foreach ($keys as $field => $key) {
        $require(get_post_meta($id, $key, false) === [($after ? $seo : $b)[$field]], $key);
    }
};
$check($mode === 'verify');
if ($mode === 'apply') {
    if ($article) {
        $result = wp_update_post(wp_slash(['ID'=>(int) $id, 'post_title'=>$article['title'], 'post_content'=>$article['content']]), true);
        $require(!is_wp_error($result) && $result === (int) $id, 'post update');
    }
    foreach ($keys as $field => $key) {
        $require(update_post_meta($id, $key, wp_slash($seo[$field]), $b[$field]), $key);
    }
    clean_post_cache($id);
    $check(true);
}
WP_CLI::success("$mode $id $home");
