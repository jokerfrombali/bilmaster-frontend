<?php
/**
 * Plugin Name: BilMaster — FAQ в каждой статье и доступность для ИИ
 * Description: Статью нельзя опубликовать без FAQ (bm_faq) и блока «Коротко»; /llms.txt и /llms-full.txt для ИИ-поисковиков;
 *              метабокс редактирования FAQ; speakable-разметка для «Коротко» и FAQ.
 */
defined('ABSPATH') || exit;

/* ---------- гарантия: у опубликованной статьи всегда есть FAQ */
add_action('transition_post_status', function ($new, $old, $post) {
    if ($post->post_type !== 'post' || $new !== 'publish') return;
    $faq = json_decode((string) get_post_meta($post->ID, 'bm_faq', true), true);
    if (is_array($faq) && count($faq) >= 3) return;
    remove_all_actions('transition_post_status');
    wp_update_post(['ID' => $post->ID, 'post_status' => 'draft']);
    set_transient('bm_faq_block_' . get_current_user_id(), get_the_title($post), 60);
}, 5, 3);
add_action('admin_notices', function () {
    if ($t = get_transient('bm_faq_block_' . get_current_user_id())) {
        delete_transient('bm_faq_block_' . get_current_user_id());
        echo '<div class="notice notice-error"><p>Статья «' . esc_html($t) . '» не опубликована: добавьте минимум 3 вопроса в блок FAQ (метабокс «FAQ статьи»).</p></div>';
    }
});

/* ---------- метабокс FAQ: «Вопрос | Ответ» построчно */
add_action('add_meta_boxes', function () {
    foreach (['post', 'page'] as $pt) add_meta_box('bm_faq', 'FAQ статьи (микроразметка FAQPage)', function ($p) {
        $faq = json_decode((string) get_post_meta($p->ID, 'bm_faq', true), true) ?: [];
        $txt = implode("\n", array_map(fn($q) => $q[0] . ' | ' . $q[1], $faq));
        wp_nonce_field('bm_faq', 'bm_faq_nonce');
        echo '<p>Одна строка — один вопрос: <code>Вопрос | Ответ</code>. Для статей обязательно ≥ 3 вопросов.</p><textarea name="bm_faq_txt" style="width:100%;min-height:180px">' . esc_textarea($txt) . '</textarea>';
    }, $pt, 'normal', 'high');
});
add_action('save_post', function ($id) {
    if (!isset($_POST['bm_faq_nonce']) || !wp_verify_nonce($_POST['bm_faq_nonce'], 'bm_faq') || !current_user_can('edit_post', $id)) return;
    $rows = [];
    foreach (preg_split('/\R/u', wp_unslash($_POST['bm_faq_txt'] ?? '')) as $l) {
        $parts = array_map('trim', explode('|', $l, 2));
        if (count($parts) === 2 && $parts[0] && $parts[1]) $rows[] = [sanitize_text_field($parts[0]), sanitize_textarea_field($parts[1])];
    }
    update_post_meta($id, 'bm_faq', wp_json_encode($rows, JSON_UNESCAPED_UNICODE));
}, 5);

/* ---------- speakable: «Коротко» и FAQ — фрагменты для голосовых/ИИ-ответов */
add_filter('wpseo_schema_webpage', function ($data) {
    if (is_singular(['post', 'page'])) $data['speakable'] = ['@type' => 'SpeakableSpecification', 'cssSelector' => ['.bm-tldr', '.bm-faq']];
    return $data;
});

/* ---------- /llms.txt и /llms-full.txt */
add_action('init', function () {
    add_rewrite_rule('^llms\.txt$', 'index.php?bm_llms=1', 'top');
    add_rewrite_rule('^llms-full\.txt$', 'index.php?bm_llms=2', 'top');
});
add_filter('query_vars', fn($v) => array_merge($v, ['bm_llms']));
add_filter('redirect_canonical', fn($r) => get_query_var('bm_llms') ? false : $r);
add_action('template_redirect', function () {
    $mode = (int) get_query_var('bm_llms');
    if (!$mode) return;
    header('Content-Type: text/plain; charset=utf-8');
    $u = fn($p) => home_url($p);
    $out = "# BilMaster\n\n> Интернет-магазин и сервис бильярдного оборудования в Москве: продажа бильярдных столов (русская пирамида, пул, снукер, 7–12 футов), перетяжка, сборка и ремонт столов, кии и аксессуары. Доставка по Москве, МО и России. Телефон: " . get_option('bm_phone') . ".\n\n";
    $out .= "## Бильярдные столы\n";
    $tables = get_term_by('slug', 'bilyardnye-stoly', 'product_cat');
    if ($tables) {
        $out .= "- [Бильярдные столы](" . get_term_link($tables) . "): " . get_term_meta($tables->term_id, 'bm_h1', true) . "\n";
        foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => $tables->term_id, 'hide_empty' => false]) as $t) $out .= "- [{$t->name}](" . get_term_link($t) . ")\n";
    }
    foreach ((array) get_option('bm_filters', []) as $f) if (strpos($f['url'], 'bilyardnye-stoly') !== false) $out .= "- [{$f['h1']}](" . $u($f['url']) . ")\n";
    $out .= "\n## Услуги: перетяжка, сборка, ремонт\n";
    $parent = get_page_by_path('uslugi');
    if ($parent) foreach (get_pages(['parent' => $parent->ID]) as $s) $out .= "- [" . get_the_title($s) . "](" . get_permalink($s) . "): " . get_post_meta($s->ID, 'bm_from', true) . ". " . get_post_meta($s->ID, '_yoast_wpseo_metadesc', true) . "\n";
    $out .= "\n## Кии и аксессуары\n";
    foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true]) as $t) if ($t->slug !== 'bilyardnye-stoly') $out .= "- [{$t->name}](" . get_term_link($t) . ")\n";
    $out .= "\n## Покупателям\n";
    foreach (['dostavka-i-oplata' => 'Доставка и оплата', 'garantiya' => 'Гарантия', 'faq' => 'Частые вопросы', 'kontakty' => 'Контакты', 'opt-i-kluby' => 'Опт и клубы'] as $p => $n) $out .= "- [$n](" . $u("/$p/") . ")\n";
    $posts = get_posts(['post_status' => 'publish', 'numberposts' => 200]);
    if ($posts) {
        $out .= "\n## Гиды и статьи\n";
        foreach ($posts as $p) {
            $out .= "- [" . get_the_title($p) . "](" . get_permalink($p) . "): " . get_post_meta($p->ID, '_yoast_wpseo_metadesc', true) . "\n";
            if ($mode === 2) foreach ((array) json_decode((string) get_post_meta($p->ID, 'bm_faq', true), true) as $q) $out .= "  - В: {$q[0]}\n    О: {$q[1]}\n";
        }
    }
    if ($mode === 2) {
        $out .= "\n## Частые вопросы по услугам\n";
        if ($parent) foreach (get_pages(['parent' => $parent->ID]) as $s) foreach ((array) json_decode((string) get_post_meta($s->ID, 'bm_faq', true), true) as $q) $out .= "- В: {$q[0]}\n  О: {$q[1]}\n";
    }
    echo $out;
    exit;
});
