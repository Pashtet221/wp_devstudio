<?php
define('ABSPATH', __DIR__);
function add_filter($hook, $callback) { $GLOBALS['hooks'][$hook] = $callback; }
function is_front_page() { return false; }
function is_singular($type) { return in_array('service', (array) $type, true); }
function is_tax($type) { return false; }
function get_queried_object_id() { return 934; }
function get_permalink($id) { return $GLOBALS['url']; }
function get_post_field($field, $id) { return basename(get_permalink($id)); }

require dirname(__DIR__) . '/includes/seo-graph.php';
$filter = $hooks['rank_math/schema/validated_data'];
$url = 'https://example.org/services/example/';
$graph = [
    ['@type'=>'WebPage', '@id'=>$url.'#webpage'],
    ['@type'=>'Article', '@id'=>$url.'#richSnippet', 'name'=>'Example',
     'mainEntityOfPage'=>['@id'=>$url.'#webpage'], 'publisher'=>['@id'=>'#organization']],
    ['@type'=>'Article', '@id'=>'#custom'],
];
if (isset($argv[1])) {
    $graph = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
    $url = explode('#', end($graph)['@id'])[0];
}
$result = $filter($graph);
$services = array_values(array_filter($result, fn($n) => $n['@type'] === 'Service'));
if (count($services) !== 1 || empty($services[0]['name']) || empty($services[0]['provider']['@id'])
    || $services[0]['url'] !== $url || $result !== $filter($result)
    || ($argc === 1 && $result[2] !== $graph[2])) {
    throw new Exception('Unexpected service schema');
}
$graph[] = $services[0];
if (count($filter($graph)) !== count($graph)-1) {
    throw new Exception('Duplicate service');
}
echo "OK $url\n";
