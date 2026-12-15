<?php
/**
 * SEO-сетка «игра × размер» (как у лидера ниши): пирамида 7–12 фт, пул 7–9 фт, снукер 10–12 фт.
 * Каждая ячейка — посадочная /catalog/bilyardnye-stoly/<игра>/<N>-futov/ (bm_filter).
 * Пустые ячейки отдают 200 с подбором «под заказ», но noindex и вне sitemap — до появления товаров.
 * Запуск: ./wp.sh eval-file /import/seo_grid.php
 */
if (!defined('WP_CLI')) exit;
$filters = get_option('bm_filters', []);
$GRID = [
    'russkaya-piramida' => ['Русская пирамида', 'для русской пирамиды', [7, 8, 9, 10, 11, 12]],
    'pul' => ['Американский пул', 'для пула', [7, 8, 9]],
    'snuker' => ['Снукер', 'для снукера', [10, 11, 12]],
];
$by_url = [];
foreach ($filters as $slug => $f) $by_url[trim($f['url'], '/')] = $slug;
$tables = get_term_by('slug', 'bilyardnye-stoly', 'product_cat');
$n_new = 0; $report = [];
foreach ($GRID as $game => [$gname, $gfor, $sizes]) {
    $gterm = get_term_by('slug', $game, 'product_cat');
    foreach ($sizes as $n) {
        $url = "/catalog/bilyardnye-stoly/$game/$n-futov/";
        $key = trim($url, '/');
        $h1 = "Бильярдные столы $gfor $n футов";
        if (isset($by_url[$key])) {
            $slug = $by_url[$key];
        } else {
            $slug = "grid-$game-$n";
            $filters[$slug] = ['id' => 'GRID-' . strtoupper($game) . "-$n", 'url' => $url, 'h1' => $h1,
                'title' => "$h1 — купить в Москве: цены, доставка и сборка",
                'desc' => "$h1: подбор под размер комнаты, доставка по Москве и РФ, сборка и выверка плиты мастерами. Поможем выбрать стол под ваше помещение.",
                'kw' => "бильярдный стол $n футов " . mb_strtolower($gname) . ' купить', 'parent_term' => $gterm->term_id, 'type' => 'Игра × размер', 'label' => "$n футов"];
            $n_new++;
        }
        $filters[$slug]['grid'] = ['game' => $game, 'size' => $n];
        $filters[$slug]['label'] = "$n футов";
        $t = get_term_by('slug', $slug, 'bm_filter');
        $tid = $t ? $t->term_id : wp_insert_term($filters[$slug]['h1'], 'bm_filter', ['slug' => $slug])['term_id'];
        $filters[$slug]['term_id'] = $tid;
        // товары: игра (подкатегория) + размер (pa_size)
        $ids = get_posts(['post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => -1, 'tax_query' => [
            'relation' => 'AND',
            ['taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => [$gterm->term_id]],
            ['taxonomy' => 'pa_size', 'field' => 'name', 'terms' => ["$n футов"]],
        ]]);
        foreach ($ids as $pid) wp_set_object_terms($pid, [(int) $tid], 'bm_filter', true);
        wp_update_term_count_now([$tid], 'bm_filter');
        $cnt = (int) get_term($tid, 'bm_filter')->count;
        $filters[$slug]['count'] = $cnt;
        $report[] = "$gname $n фт: $cnt" . (isset($by_url[$key]) ? ' (из листа 03)' : ' (новая)');
    }
}
update_option('bm_filters', $filters);
flush_rewrite_rules(false);
WP_CLI::log(implode("\n", $report));
WP_CLI::success("Сетка игра × размер: 12 ячеек, новых посадочных $n_new");
