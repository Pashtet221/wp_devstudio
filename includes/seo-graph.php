<?php
defined('ABSPATH') || exit;

// Reuse the Rank Math graph and identifiers. Leave editor-defined schemas alone.
// Match resolved IDs after Rank Math finishes building the graph.
add_filter('rank_math/schema/validated_data', static function ($graph) {
    if (!is_array($graph)) {
        return $graph;
    }
    $types = [];
    foreach ($graph as $node) {
        $types = array_merge($types, (array) ($node['@type'] ?? []));
    }
    if (in_array('BreadcrumbList', $types, true) && (is_singular('product') || is_tax('product_cat'))) {
        // WooCommerce builds a second trail after wp_head. Keep its Product data.
        add_filter('woocommerce_structured_data_breadcrumblist', '__return_empty_array', 99);
    }
    if (!in_array('WebPage', $types, true) || !(is_front_page() || is_singular(['service', 'post']))) {
        return $graph;
    }
    $url = get_permalink(get_queried_object_id());
    $page = $url . '#webpage';
    foreach ($graph as $key => $node) {
        if (($node['@id'] ?? '') !== $url . '#richSnippet' || ($node['mainEntityOfPage']['@id'] ?? '') !== $page) {
            continue;
        }
        $type = $node['@type'] ?? '';
        if (is_singular('service') && $type === 'Article') {
            // The OpenCart template already prints its own Service outside Rank Math.
            if (in_array('Service', $types, true) || get_post_field('post_name', get_queried_object_id()) === 'perenos-internet-magazina-s-opencart-na-wordpress-woocommerce') {
                unset($graph[$key]);
                continue;
            }
            $service = array_intersect_key($node, array_flip(['@id', 'name', 'description', 'image', 'mainEntityOfPage']));
            $service['@type'] = 'Service';
            $service['url'] = $url;
            if (!empty($node['publisher']['@id'])) {
                $service['provider'] = ['@id' => $node['publisher']['@id']];
            }
            $graph[$key] = $service;
        } elseif (is_front_page() && $type === 'Article') {
            unset($graph[$key]);
        } elseif (is_singular('post') && $type === 'NewsArticle' && in_array(get_queried_object_id(), [429, 1150], true)) {
            $graph[$key]['@type'] = 'BlogPosting';
        }
    }
    return $graph;
}, 99);
