<?php
/**
 * FAQ (5 вопросов) + «Коротко» для 150 статей из import/faq/out-*.json → мета bm_faq + первый абзац статьи.
 * Запуск: ./wp.sh eval-file /import/import_faq.php
 */
if (!defined('WP_CLI')) exit;
$all = [];
foreach (glob('/import/faq/out-*.json') as $f) $all += (array) json_decode(file_get_contents($f), true);
global $wpdb;
$n = 0; $miss = [];
foreach ($wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key='bm_pid' AND meta_value LIKE 'PG-%'") as $r) {
    if (get_post_type($r->post_id) !== 'post') continue;
    $d = $all[$r->meta_value] ?? null;
    if (!$d || empty($d['faq'])) { $miss[] = $r->meta_value; continue; }
    update_post_meta($r->post_id, 'bm_faq', wp_json_encode($d['faq'], JSON_UNESCAPED_UNICODE));
    update_post_meta($r->post_id, 'bm_tldr', $d['tldr']);
    $n++;
}
WP_CLI::success("FAQ записан в $n статей" . ($miss ? '; нет данных: ' . implode(',', $miss) : ''));
