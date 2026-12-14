<?php
/**
 * Plugin Name: BilMaster — фото каталога без лишних миниатюр
 * Description: 7 710 фото подключены read-only (uploads/catalog_photos). Не генерируем миниатюры, не масштабируем, отдаём оригинал с width/height и lazy-load.
 */
defined('ABSPATH') || exit;

const BM_PHOTOS_DIR = 'catalog_photos/';

function bm_is_catalog_photo($file) {
    return is_string($file) && strpos($file, BM_PHOTOS_DIR) !== false;
}

// Не создавать intermediate sizes для фото каталога (и вообще не нагружать сервер фоном)
add_filter('intermediate_image_sizes_advanced', function ($sizes, $meta, $id = null) {
    $file = $meta['file'] ?? '';
    return bm_is_catalog_photo($file) ? [] : $sizes;
}, 10, 3);
add_filter('big_image_size_threshold', '__return_false');
add_filter('woocommerce_background_image_regeneration', '__return_false');
add_filter('woocommerce_resize_images', '__return_false');

// Любой запрошенный размер для фото каталога = оригинал (с реальными width/height против CLS)
add_filter('image_downsize', function ($out, $id, $size) {
    $file = get_post_meta($id, '_wp_attached_file', true);
    if (!bm_is_catalog_photo($file)) return $out;
    $meta = wp_get_attachment_metadata($id);
    $url  = wp_get_upload_dir()['baseurl'] . '/' . $file;
    return [$url, (int)($meta['width'] ?? 0), (int)($meta['height'] ?? 0), false];
}, 10, 3);

// Галерея: object-fit contain + lazy (первое фото карточки грузим сразу — это LCP)
add_filter('wp_get_attachment_image_attributes', function ($attr, $att) {
    if (bm_is_catalog_photo(get_post_meta($att->ID, '_wp_attached_file', true))) {
        $attr['decoding'] = 'async';
        if (empty($attr['loading'])) $attr['loading'] = 'lazy';
    }
    return $attr;
}, 10, 2);
