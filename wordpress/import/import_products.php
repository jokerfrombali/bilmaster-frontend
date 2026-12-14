<?php
/**
 * Импорт товаров BilMaster (WooCommerce CRUD), батчами: ./wp.sh eval-file /import/import_products.php <offset> <limit>
 * Второй проход связей (upsell/cross-sell): ./wp.sh eval-file /import/import_products.php links
 */
if (!defined('WP_CLI')) exit;
wp_defer_term_counting(true);
wp_suspend_cache_invalidation(true);
define('WP_IMPORTING', true);

$B = json_decode(file_get_contents('/import/bundle.json'), true);
$P = $B['products'];
$cat_ids = get_option('bm_cat_ids');
$brand_ids = get_option('bm_brand_ids');
$filters = get_option('bm_filters');
$hub_ids = [];
foreach (get_terms(['taxonomy' => 'category', 'hide_empty' => false]) as $t) if ($pid = get_term_meta($t->term_id, 'bm_pid', true)) $hub_ids[$pid] = $t->term_id;

global $wpdb;
$uid2id = [];
foreach ($wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key='_bm_uid'") as $r) $uid2id[$r->meta_value] = (int) $r->post_id;

/* ---------- второй проход: сопутствующие */
if (($args[0] ?? '') === 'links') {
    $n = 0;
    foreach ($P as $p) {
        if (empty($p['related']) || empty($uid2id[$p['uid']])) continue;
        $ids = array_values(array_filter(array_map(fn($u) => $uid2id[$u] ?? 0, $p['related'])));
        $prod = wc_get_product($uid2id[$p['uid']]);
        $prod->set_cross_sell_ids(array_slice($ids, 0, 4));
        $prod->set_upsell_ids(array_slice($ids, 4, 4));
        $prod->save();
        $n++;
    }
    WP_CLI::success("Связи сопутствующих: $n товаров");
    return;
}

$offset = (int) ($args[0] ?? 0);
$limit = (int) ($args[1] ?? 500);
$filter_by_uid = [];
foreach ($filters as $slug => $f) foreach ($B['filters'] as $bf) if ($bf['slug'] === $slug) foreach ($bf['uids'] as $u) $filter_by_uid[$u][] = (int) $f['term_id'];

$upload = wp_get_upload_dir();
$att_by_src = [];
foreach ($wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value LIKE 'catalog_photos/%'") as $r) $att_by_src[$r->meta_value] = (int) $r->post_id;

function bm_term_ids($tax, $values) {
    $ids = [];
    foreach ($values as $v) {
        $v = trim($v);
        if ($v === '') continue;
        $t = term_exists($v, $tax);
        if (!$t) $t = wp_insert_term($v, $tax);
        if (!is_wp_error($t)) $ids[] = (int) $t['term_id'];
    }
    return $ids;
}
function bm_attach($rel, $parent, $alt, &$cache, $base) {
    if (isset($cache[$rel])) {
        update_post_meta($cache[$rel], '_wp_attachment_image_alt', $alt);
        wp_update_post(['ID' => $cache[$rel], 'post_title' => $alt]);
        return $cache[$rel];
    }
    $path = $base . '/' . $rel;
    if (!file_exists($path)) return 0;
    $type = wp_check_filetype($path)['type'] ?: 'image/jpeg';
    $id = wp_insert_attachment(['post_mime_type' => $type, 'post_title' => $alt, 'post_status' => 'inherit', 'post_parent' => $parent], $rel, $parent, false, false);
    if (!$id || is_wp_error($id)) return 0;
    update_post_meta($id, '_wp_attached_file', $rel);
    $sz = @getimagesize($path);
    wp_update_attachment_metadata($id, ['width' => $sz[0] ?? 0, 'height' => $sz[1] ?? 0, 'file' => $rel, 'sizes' => [], 'filesize' => filesize($path)]);
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    return $cache[$rel] = $id;
}

$done = 0; $errors = 0;
foreach (array_slice($P, $offset, $limit) as $p) {
    try {
        $id = $uid2id[$p['uid']] ?? 0;
        $prod = $id ? wc_get_product($id) : new WC_Product_Simple();
        $prod->set_name($p['name']);
        $prod->set_slug($p['slug']);
        $prod->set_status('publish');
        $prod->set_catalog_visibility('visible');
        $prod->set_description($p['desc']);
        $prod->set_short_description('');
        $prod->set_regular_price($p['price'] ? (string) round($p['price']) : '');
        $prod->set_stock_status($p['stock']);
        $prod->set_reviews_allowed(false);
        $prod->set_category_ids(array_filter([(int) ($cat_ids[$p['cat_pid']] ?? 0)]));
        try { $prod->set_sku($p['sku'] ?: ('BM-' . $p['uid'])); } catch (Exception $e) { $prod->set_sku('BM-' . $p['uid']); }
        if ($p['ean'] && method_exists($prod, 'set_global_unique_id')) { try { $prod->set_global_unique_id($p['ean']); } catch (Exception $e) {} }

        // атрибуты: таксономии pa_* + остальные характеристики как локальные
        $attrs = [];
        $tax = $p['tax'];
        if (!empty($p['brand_pid']) && isset($brand_ids[$p['brand_pid']])) $tax_ids['brand'] = [(int) $brand_ids[$p['brand_pid']]];
        else $tax_ids = [];
        foreach (['game_type', 'size', 'hardness', 'color', 'country'] as $k) if (!empty($tax[$k])) $tax_ids[$k] = bm_term_ids('pa_' . $k, $tax[$k]);
        $pos = 0;
        foreach ($tax_ids as $k => $ids) {
            if (!$ids) continue;
            $a = new WC_Product_Attribute();
            $a->set_id(wc_attribute_taxonomy_id_by_name($k));
            $a->set_name('pa_' . $k);
            $a->set_options($ids);
            $a->set_position($pos++);
            $a->set_visible(true);
            $attrs['pa_' . $k] = $a;
        }
        if ($p['brand']) $p['attrs'] = array_merge([['Производитель', $p['brand']]], $p['attrs']);
        foreach ($p['attrs'] as [$k, $v]) {
            $key = sanitize_title($k);
            if (isset($attrs[$key])) continue;
            $a = new WC_Product_Attribute();
            $a->set_name($k);
            $a->set_options([$v]);
            $a->set_position($pos++);
            $a->set_visible(true);
            $attrs[$key] = $a;
        }
        $prod->set_attributes($attrs);
        $id = $prod->save();

        // фото: галерея с alt из SEO-карты
        $gal = [];
        foreach ($p['images'] as $i => $rel) {
            $alt = $p['alt'] . ($i ? ' — фото ' . ($i + 1) : '');
            if ($aid = bm_attach($rel, $id, $alt, $att_by_src, $upload['basedir'])) $gal[] = $aid;
        }
        if ($gal) { $prod->set_image_id($gal[0]); $prod->set_gallery_image_ids(array_slice($gal, 1)); }
        $prod->update_meta_data('_bm_uid', $p['uid']);
        $prod->update_meta_data('_bm_ean', $p['ean']);
        $prod->update_meta_data('_bm_brand', $p['brand']);
        $prod->update_meta_data('_bm_hub', $hub_ids[$p['hub_pid']] ?? 0);
        $prod->update_meta_data('_yoast_wpseo_title', $p['yoast']['title']);
        $prod->update_meta_data('_yoast_wpseo_metadesc', $p['yoast']['desc']);
        $prod->update_meta_data('_yoast_wpseo_focuskw', $p['yoast']['kw']);
        $prod->save();
        if (!empty($tax_ids)) foreach ($tax_ids as $k => $ids) wp_set_object_terms($id, $ids, 'pa_' . $k);
        wp_set_object_terms($id, $filter_by_uid[$p['uid']] ?? [], 'bm_filter');
        $uid2id[$p['uid']] = $id;
        $done++;
    } catch (Throwable $e) {
        $errors++;
        WP_CLI::warning($p['uid'] . ': ' . $e->getMessage());
    }
}
wp_suspend_cache_invalidation(false);
wp_defer_term_counting(false);
WP_CLI::success("Товары $offset..+$limit: $done, ошибок $errors");
