<?php
/**
 * Импорт SEO-структуры BilMaster: настройки, категории, бренды (pa_brand), атрибуты, 125 SEO-фильтров,
 * страницы услуг/инфо, блог (хабы + 150 статей-шаблонов), меню, редиректы.
 * Запуск: ./wp.sh eval-file /import/import_structure.php
 */
if (!defined('WP_CLI')) exit;
$B = json_decode(file_get_contents('/import/bundle.json'), true);
$S = json_decode(file_get_contents('/import/services.json'), true);
$svc = $S['services']; $svc_info = $S['info'];
$log = fn($m) => WP_CLI::log($m);

/* ---------- базовые настройки */
update_option('blogname', 'BilMaster');
update_option('blogdescription', 'Бильярдные столы, перетяжка и сборка в Москве');
update_option('timezone_string', 'Europe/Moscow');
update_option('permalink_structure', '/blog/%category%/%postname%/');
update_option('category_base', 'blog');
update_option('woocommerce_permalinks', ['product_base' => '/product', 'category_base' => 'catalog', 'tag_base' => 'product-tag', 'attribute_base' => '', 'use_verbose_page_rules' => false]);
update_option('woocommerce_currency', 'RUB');
update_option('woocommerce_currency_pos', 'right_space');
update_option('woocommerce_price_thousand_sep', ' ');
update_option('woocommerce_price_decimal_sep', ',');
update_option('woocommerce_price_num_decimals', 0);
update_option('woocommerce_default_country', 'RU:MOW');
update_option('woocommerce_enable_reviews', 'no');
update_option('woocommerce_coming_soon', 'no');
update_option('woocommerce_store_pages_only', 'no');
update_option('bm_phone', '+7 (495) 000-00-00');
update_option('bm_catalog_h1', $B['catalog']['h1']);
update_option('wpseo_titles', array_merge((array) get_option('wpseo_titles', []), [
    'title-product' => '%%title%% — купить за %%wc_price%% в Москве и РФ | %%sitename%%',
    'metadesc-product' => '%%title%% — купить в интернет-магазине бильярдного оборудования. Оригинал, характеристики, фото, доставка по Москве и РФ.',
    'title-tax-product_cat' => '%%term_title%% — купить в Москве и РФ: цены, каталог, доставка',
    'title-post' => '%%title%% — экспертный гид | %%sitename%%',
    'breadcrumbs-enable' => true, 'breadcrumbs-home' => 'Главная', 'breadcrumbs-sep' => '›',
    'noindex-tax-product_tag' => true, 'noindex-tax-post_tag' => true, 'noindex-tax-post_format' => true, 'noindex-author-wpseo' => true,
    'disable-author' => true, 'disable-date' => true, 'noindex-tax-bm_filter' => false,
]));

/* ---------- атрибуты WooCommerce */
$attrs = ['brand' => 'Бренд', 'game_type' => 'Тип игры', 'size' => 'Размер', 'hardness' => 'Жёсткость', 'color' => 'Цвет', 'country' => 'Страна производства'];
foreach ($attrs as $slug => $label) {
    if (!wc_attribute_taxonomy_id_by_name($slug)) {
        wc_create_attribute(['name' => $label, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => $slug === 'brand']);
    }
    register_taxonomy('pa_' . $slug, ['product'], ['hierarchical' => false, 'rewrite' => false]);
}
$log('Атрибуты: ' . count($attrs));

/* ---------- Yoast-мета терминов */
function bm_term_seo($term_id, $tax, $title, $desc, $kw = '') {
    $o = get_option('wpseo_taxonomy_meta', []);
    $o[$tax][$term_id] = array_merge($o[$tax][$term_id] ?? [], array_filter(['wpseo_title' => $title, 'wpseo_desc' => $desc, 'wpseo_focuskw' => $kw]));
    update_option('wpseo_taxonomy_meta', $o);
}
function bm_upsert_term($name, $slug, $tax, $parent = 0, $desc = '') {
    $t = get_term_by('slug', $slug, $tax);
    if ($t && (int) $t->parent === (int) $parent) { wp_update_term($t->term_id, $tax, ['name' => $name, 'description' => $desc]); return $t->term_id; }
    foreach (get_terms(['taxonomy' => $tax, 'slug' => $slug, 'hide_empty' => false, 'parent' => $parent]) as $x) { wp_update_term($x->term_id, $tax, ['name' => $name, 'description' => $desc]); return $x->term_id; }
    $r = wp_insert_term($name, $tax, ['slug' => $slug, 'parent' => $parent, 'description' => $desc]);
    if (is_wp_error($r)) { WP_CLI::warning("$tax/$slug: " . $r->get_error_message()); return 0; }
    return $r['term_id'];
}

/* ---------- блог: хабы как рубрики /blog/<хаб>/ */
$hub_ids = [];
foreach ($B['pages'] as $p) {
    if ($p['type'] !== 'хаб' || $p['url'] === '/blog/') continue;
    $slug = basename(rtrim($p['url'], '/'));
    $name = trim(preg_split('/[:—]/u', $p['h1'])[0]);
    $id = bm_upsert_term($name, $slug, 'category', 0, '<p>' . esc_html($p['desc']) . '</p>');
    update_term_meta($id, 'bm_h1', $p['h1']);
    update_term_meta($id, 'bm_pid', $p['pid']);
    bm_term_seo($id, 'category', $p['title'], $p['desc']);
    $hub_ids[$p['pid']] = $id;
}
wp_update_term(1, 'category', ['name' => 'Новости', 'slug' => 'novosti']);
$log('Хабы блога: ' . count($hub_ids));

/* ---------- категории каталога (лист 02): /catalog/... */
$cat_ids = [];
$hub_for_cat = [];
foreach ($B['products'] as $pr) $hub_for_cat[$pr['cat_pid']] = $pr['hub_pid'];
$igro = bm_upsert_term('Игротека', 'igroteka', 'product_cat', 0, '');
update_term_meta($igro, 'bm_h1', 'Игротека: аэрохоккей, настольный футбол, покер и дартс');
bm_term_seo($igro, 'product_cat', 'Игротека: аэрохоккей, настольный футбол, покер и дартс — купить в Москве и РФ', 'Аэрохоккей, настольный футбол (кикер), покерные наборы и дартс для дома и клубов. Доставка по Москве и всей России.');
$order = ['PG-003' => 1, 'PG-008' => 2]; // столы → кии → остальное
foreach ($B['categories'] as $c) {
    $parent = 0;
    if ($c['parent_path'] === 'igroteka') $parent = $igro;
    elseif ($c['parent_path']) {
        $pp = get_term_by('slug', basename($c['parent_path']), 'product_cat');
        $parent = $pp ? $pp->term_id : 0;
    }
    $id = bm_upsert_term($c['name'], $c['slug'], 'product_cat', $parent, '');
    update_term_meta($id, 'bm_h1', $c['h1']);
    update_term_meta($id, 'bm_pid', $c['pid']);
    update_term_meta($id, 'order', $order[$c['pid']] ?? (10 + (int) substr($c['pid'], 3)));
    if (isset($hub_for_cat[$c['pid']], $hub_ids[$hub_for_cat[$c['pid']]])) update_term_meta($id, 'bm_hub', $hub_ids[$hub_for_cat[$c['pid']]]);
    bm_term_seo($id, 'product_cat', $c['title'], $c['desc'], $c['kw']);
    $cat_ids[$c['pid']] = $id;
}
update_term_meta($igro, 'order', 90);
update_option('bm_cat_ids', $cat_ids);
$log('Категории: ' . count($cat_ids));

/* ---------- бренд-лендинги (pa_brand) /brands/<slug>/ */
$brand_ids = [];
foreach ($B['brands'] as $b) {
    $id = bm_upsert_term($b['name'], $b['slug'], 'pa_brand', 0, '');
    update_term_meta($id, 'bm_h1', $b['h1']);
    update_term_meta($id, 'bm_pid', $b['pid']);
    bm_term_seo($id, 'pa_brand', $b['title'], $b['desc'], $b['kw']);
    $brand_ids[$b['pid']] = $id;
}
update_option('bm_brand_ids', $brand_ids);
$log('Бренды: ' . count($brand_ids));

/* ---------- 125 SEO-фильтров (лист 03) */
$filters = [];
foreach ($B['filters'] as $f) {
    $parent = $cat_ids[$f['parent_pid']] ?? 0;
    $label = $f['type'] === 'Бренд × Категория' ? trim(str_replace(get_term($parent)->name ?? '', '', $f['h1'])) : $f['h1'];
    if ($f['type'] === 'Бренд × Категория') $label = preg_replace('/^.*\s(\S+)$/u', '$1', $f['h1']);
    $tid = bm_upsert_term($f['h1'], $f['slug'], 'bm_filter', 0, '');
    $filters[$f['slug']] = ['id' => $f['id'], 'url' => $f['url'], 'h1' => $f['h1'], 'title' => $f['title'], 'desc' => $f['desc'], 'kw' => $f['kw'],
        'parent_term' => $parent, 'term_id' => $tid, 'type' => $f['type'], 'label' => $f['type'] === 'Бренд × Категория' ? $label : preg_replace('/\s*\(.*\)$/u', '', $f['h1'])];
}
foreach ((array) get_option('bm_filters', []) as $k => $old) {   // сетку «игра × размер» (seo_grid.php) не теряем
    if (!empty($old['grid'])) $filters[$k] = isset($filters[$k]) ? $filters[$k] + ['grid' => $old['grid']] : $old;
}
update_option('bm_filters', $filters);
$log('SEO-фильтры: ' . count($filters));

/* ---------- страницы: услуги, B2B, инфо, блог */
function bm_upsert_page($slug, $title, $content, $parent = 0, $meta = []) {
    $ex = get_posts(['post_type' => 'page', 'name' => $slug, 'post_parent' => $parent, 'post_status' => 'any', 'numberposts' => 1]);
    $arr = ['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content, 'post_parent' => $parent];
    if ($ex) $arr['ID'] = $ex[0]->ID;
    $id = wp_insert_post(wp_slash($arr));
    foreach ($meta as $k => $v) update_post_meta($id, $k, $v);
    return $id;
}
function bm_yoast_post($id, $title, $desc, $kw = '') {
    update_post_meta($id, '_yoast_wpseo_title', $title);
    update_post_meta($id, '_yoast_wpseo_metadesc', $desc);
    if ($kw) update_post_meta($id, '_yoast_wpseo_focuskw', $kw);
}
$page_ids = [];
$by_pid = [];
foreach ($B['pages'] as $p) $by_pid[$p['pid']] = $p;

// Каталог (магазин) /catalog/
$shop = bm_upsert_page('catalog', 'Каталог', '');
update_option('woocommerce_shop_page_id', $shop);
bm_yoast_post($shop, $B['catalog']['title'], $B['catalog']['desc']);
// Главная
$home = bm_upsert_page('glavnaya', 'Бильярдные столы, перетяжка и сборка в Москве', '');
update_option('show_on_front', 'page');
update_option('page_on_front', $home);
bm_yoast_post($home, 'Бильярдные столы купить в Москве — продажа, перетяжка и сборка | BilMaster', 'Бильярдные столы 7–12 футов для русской пирамиды, пула и снукера. Перетяжка, сборка и ремонт столов в Москве и МО за 1 день. Кии и аксессуары с доставкой по РФ.', 'бильярдные столы купить');
// Блог
$blog = bm_upsert_page('blog', 'Блог', '');
update_option('page_for_posts', $blog);
if (isset($by_pid['PG-044'])) bm_yoast_post($blog, $by_pid['PG-044']['title'], $by_pid['PG-044']['desc']);

// Услуги (контент — services.json: цены по размерам, состав, этапы, FAQ)
$uslugi = 0;
foreach ($svc as $s) {
    $parent = $s['parent'] === 'uslugi' ? $uslugi : 0;
    $id = bm_upsert_page($s['slug'], $s['h1'], $s['content'], $parent, ['bm_service' => 1, 'bm_faq' => wp_json_encode($s['faq'], JSON_UNESCAPED_UNICODE), 'bm_pid' => $s['pid'], 'bm_from' => $s['from'] ?? '', 'bm_short' => $s['short'] ?? $s['h1']]);
    if ($s['slug'] === 'uslugi') $uslugi = $id;
    bm_yoast_post($id, $s['title'], $s['desc'], $s['kw'] ?? '');
    $page_ids[$s['pid']] = $id;
}
// Инфо-страницы (доверие)
foreach (['PG-040', 'PG-041', 'PG-042', 'PG-043'] as $pid) {
    $p = $by_pid[$pid];
    $slug = trim($p['url'], '/');
    $content = $svc_info[$pid] ?? '';
    $meta = ['bm_pid' => $pid, 'bm_h1' => $p['h1']];
    if (!empty($S['info_faq'][$pid])) $meta['bm_faq'] = wp_json_encode($S['info_faq'][$pid], JSON_UNESCAPED_UNICODE);
    $id = bm_upsert_page($slug, trim(preg_split('/[,:]/u', $p['h1'])[0]), $content, 0, $meta);
    bm_yoast_post($id, $p['title'], $p['desc']);
    $page_ids[$pid] = $id;
}
update_option('bm_page_ids', $page_ids);
$log('Страницы: ' . count($page_ids) . ' + главная, каталог, блог');

/* ---------- 150 статей: шаблон с планом H2–H3, FAQ-блоком, перелинковкой (черновики до написания текста) */
$FAQ = [];
foreach (glob('/import/faq/out-*.json') as $ff) $FAQ += (array) json_decode(file_get_contents($ff), true);
$admin = get_users(['role' => 'administrator', 'number' => 1])[0]->ID;
$n = 0;
foreach ($B['pages'] as $p) {
    if ($p['type'] !== 'статья') continue;
    $slug = basename(rtrim($p['url'], '/'));
    $hub = $hub_ids[$p['parent']] ?? 1;
    $tl = $FAQ[$p['pid']]['tldr'] ?? '[краткий ответ на главный вопрос статьи — 2–3 предложения]';
    $body = "<!-- wp:paragraph {\"className\":\"bm-tldr\"} --><p class=\"bm-tldr\"><strong>Коротко:</strong> " . esc_html($tl) . "</p><!-- /wp:paragraph -->\n";
    foreach ($p['outline'] as $o) {
        if (preg_match('/Частые вопросы|FAQ/u', $o['h'])) continue; // FAQ выводится отдельным блоком с FAQPage
        $lvl = $o['lvl'] === 'H3' ? 3 : 2;
        $body .= "<!-- wp:heading {\"level\":$lvl} --><h$lvl class=\"wp-block-heading\">" . esc_html($o['h']) . "</h$lvl><!-- /wp:heading -->\n";
        $body .= "<!-- wp:paragraph {\"className\":\"bm-brief\"} --><p class=\"bm-brief\"><em>ТЗ раздела для автора:</em> " . esc_html($o['t']) . ($o['need'] ? '. Обязательно: ' . esc_html($o['need']) : '') . ($o['media'] && $o['media'] !== 'None' ? '. Медиа: ' . esc_html($o['media']) : '') . ($o['vol'] ? ". Объём ≈ {$o['vol']} зн." : '') . "</p><!-- /wp:paragraph -->\n";
    }
    $ex = get_posts(['post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => 'bm_pid', 'meta_value' => $p['pid']]);
    $arr = ['post_type' => 'post', 'post_status' => $ex ? $ex[0]->post_status : 'draft', 'post_title' => $p['h1'], 'post_name' => $slug, 'post_content' => $body,
        'post_category' => [$hub], 'post_author' => $admin, 'post_excerpt' => $p['desc']];
    if ($ex) { $arr['ID'] = $ex[0]->ID; if (strlen(trim($ex[0]->post_content)) > 200 && $ex[0]->post_status === 'publish') unset($arr['post_content']); }
    $id = wp_insert_post(wp_slash($arr));
    bm_yoast_post($id, $p['title'], $p['desc'], $p['main_q'] ?? '');
    update_post_meta($id, 'bm_pid', $p['pid']);
    update_post_meta($id, 'bm_links', wp_json_encode($p['links'], JSON_UNESCAPED_UNICODE));
    update_post_meta($id, 'bm_main_q', $p['main_q'] ?? '');
    if (!empty($FAQ[$p['pid']]['faq'])) { update_post_meta($id, 'bm_faq', wp_json_encode($FAQ[$p['pid']]['faq'], JSON_UNESCAPED_UNICODE)); update_post_meta($id, 'bm_tldr', $FAQ[$p['pid']]['tldr']); }
    $n++;
}
$log("Статьи-шаблоны: $n");

/* ---------- редиректы объединённых дублей */
$r = [];
foreach ($B['redirects'] as $x) $r[$x['from']] = $x['to'];
update_option('bm_redirects', $r);
$log('Редиректы: ' . count($r));
flush_rewrite_rules(false);
WP_CLI::success('Структура импортирована');
