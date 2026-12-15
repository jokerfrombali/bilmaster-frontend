<?php
/**
 * BilMaster — дочерняя тема Blocksy (дизайн D: фото + Oswald + лайм).
 * Приоритет: бильярдные столы → перетяжка и услуги → кии → остальное.
 */
defined('ABSPATH') || exit;

define('BM_URI', get_stylesheet_directory_uri());

add_action('after_setup_theme', function () {
    register_nav_menus(['bm_primary' => 'Главное меню (столы → услуги → кии → остальное)', 'bm_top' => 'Верхняя строка']);
    add_theme_support('title-tag');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('bilmaster', get_stylesheet_uri(), ['ct-main-styles'], filemtime(get_stylesheet_directory() . '/style.css'));
    wp_enqueue_script('bilmaster', BM_URI . '/assets/bm.js', [], filemtime(get_stylesheet_directory() . '/assets/bm.js'), ['strategy' => 'defer', 'in_footer' => true]);
}, 20);

add_action('wp_head', function () {
    echo '<link rel="preload" href="' . esc_url(BM_URI . '/assets/oswald.ttf') . '" as="font" type="font/ttf" crossorigin>' . "\n";
    if (is_front_page()) echo '<link rel="preload" as="image" href="' . esc_url(BM_URI . '/assets/room.jpg') . '" media="(min-width:651px)"><link rel="preload" as="image" href="' . esc_url(BM_URI . '/assets/room-sm.jpg') . '" media="(max-width:650px)">' . "\n";
    echo '<meta name="theme-color" content="#064736">' . "\n";
}, 1);

/* ------------------------------------------------------------------ helpers */
function bm_phone() { return get_option('bm_phone', '+7 (495) 000-00-00'); }
function bm_tel() { return 'tel:' . preg_replace('/[^0-9+]/', '', bm_phone()); }
function bm_cat_url($slug) { $t = get_term_by('slug', $slug, 'product_cat'); return $t ? get_term_link($t) : home_url('/catalog/'); }
function bm_page_url($path) { $p = get_page_by_path($path); return $p ? get_permalink($p) : home_url('/' . $path . '/'); }
function bm_icon($n) {
    $i = [
        'table' => '<path d="M3 8h18v5H3z"/><path d="M5 13v6M19 13v6M12 13v6"/>', 'cloth' => '<rect x="4" y="5" width="13" height="14" rx="1"/><path d="M17 7a2 5 0 0 1 0 10"/>',
        'truck' => '<rect x="2" y="7" width="12" height="9"/><path d="M14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'shield' => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/>', 'tools' => '<path d="M14 6a4 4 0 0 0 5 5l-9 9-3-3 9-9a4 4 0 0 0-2-2z"/>',
        'cue' => '<path d="M4 20 20 4"/><path d="M17 4h3v3"/>', 'parts' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>', 'cart' => '<path d="M3 4h2l2.5 11h11L21 7H6.2"/><circle cx="9" cy="19" r="1.5"/><circle cx="18" cy="19" r="1.5"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>', 'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'rack' => '<rect x="6" y="3" width="12" height="18" rx="1"/><path d="M9 6v10M12 6v10M15 6v10"/>',
    ];
    return '<svg class="bm-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($i[$n] ?? $i['parts']) . '</svg>';
}
function bm_services() {
    $parent = get_page_by_path('uslugi');
    if (!$parent) return [];
    $order = ['peretyazhka-sukna' => 1, 'sborka-i-ustanovka-stola' => 2, 'remont-stolov-luz-i-reziny' => 3, 'razborka-i-perevozka' => 4, 'remont-kiev-zamena-nakleyki' => 5];
    $pages = get_pages(['child_of' => $parent->ID, 'parent' => $parent->ID]);
    usort($pages, fn($a, $b) => ($order[$a->post_name] ?? 9) <=> ($order[$b->post_name] ?? 9));
    return $pages;
}
function bm_services_icon($slug) {
    return ['peretyazhka-sukna' => 'cloth', 'sborka-i-ustanovka-stola' => 'tools', 'remont-stolov-luz-i-reziny' => 'parts', 'razborka-i-perevozka' => 'truck', 'remont-kiev-zamena-nakleyki' => 'cue'][$slug] ?? 'tools';
}
// Главное меню по приоритету, если в админке меню не задано
function bm_primary_items() {
    return [
        [bm_cat_url('bilyardnye-stoly'), 'Бильярдные столы', 1], [bm_page_url('uslugi/peretyazhka-sukna'), 'Перетяжка столов', 1],
        [bm_page_url('uslugi/sborka-i-ustanovka-stola'), 'Сборка'], [bm_page_url('uslugi/remont-stolov-luz-i-reziny'), 'Ремонт столов'],
        [bm_page_url('uslugi'), 'Все услуги'], [bm_cat_url('kii'), 'Кии'], [bm_cat_url('sukno'), 'Сукно'], [bm_cat_url('shary'), 'Шары'],
        [bm_cat_url('svetilniki'), 'Светильники'], [bm_cat_url('kievnicy-i-mebel'), 'Мебель'], [home_url('/catalog/'), 'Весь каталог'],
    ];
}

// Количество товаров в категории вместе с подкатегориями
function bm_cat_total($term) {
    if (!$term) return 0;
    $n = (int) $term->count;
    foreach (get_term_children($term->term_id, 'product_cat') as $c) { $t = get_term($c, 'product_cat'); $n += (int) $t->count; }
    return $n;
}
// Blocksy: свои хлебные крошки и шапку-hero не выводим (крошки — Yoast, H1 — наш)
add_filter('blocksy:hero:enabled', '__return_false');
add_filter('blocksy:breadcrumbs:enabled', '__return_false');

/* ------------------------------------------------------------------ шорткоды */
add_shortcode('bm_services', function () {
    $o = '<div class="bm-svcards">';
    foreach (bm_services() as $s) {
        $o .= '<a class="' . ($s->post_name === 'peretyazhka-sukna' ? 'is-top' : '') . '" href="' . esc_url(get_permalink($s)) . '">' . bm_icon(bm_services_icon($s->post_name))
            . '<b>' . esc_html(get_the_title($s)) . '</b><span>' . esc_html(get_post_meta($s->ID, '_yoast_wpseo_metadesc', true)) . '</span><em>' . esc_html(get_post_meta($s->ID, 'bm_from', true)) . '</em></a>';
    }
    return $o . '</div>';
});

/* ------------------------------------------------------------------ SEO-сетка «игра × размер» */
function bm_grid_table() {
    $cells = [];
    foreach ((array) get_option('bm_filters', []) as $f) if (!empty($f['grid'])) $cells[$f['grid']['game']][$f['grid']['size']] = $f;
    $rows = ['russkaya-piramida' => 'Русская пирамида', 'pul' => 'Американский пул', 'snuker' => 'Снукер'];
    $o = '<div class="bm-gridwrap"><table class="bm-gridt"><caption>Бильярдные столы: игра × размер</caption><thead><tr><th scope="col">Игра</th>';
    foreach (range(7, 12) as $n) $o .= '<th scope="col">' . $n . ' фт</th>';
    $o .= '</tr></thead><tbody>';
    foreach ($rows as $g => $name) {
        $o .= '<tr><th scope="row"><a href="' . esc_url(bm_cat_url($g)) . '">' . esc_html($name) . '</a></th>';
        foreach (range(7, 12) as $n) {
            $f = $cells[$g][$n] ?? null;
            if (!$f) { $o .= '<td class="is-na">—</td>'; continue; }
            $t = get_term((int) $f['term_id'], 'bm_filter');
            $c = ($t && !is_wp_error($t)) ? (int) $t->count : 0;
            $o .= '<td><a href="' . esc_url(home_url($f['url'])) . '"><b>' . $n . ' футов</b><small>' . ($c ? $c . ' ' . _n('модель', 'модели', $c, 'bilmaster') : 'под заказ') . '</small></a></td>';
        }
        $o .= '</tr>';
    }
    return $o . '</tbody></table></div>';
}
add_action('woocommerce_before_shop_loop', function () {
    if (is_product_category(['bilyardnye-stoly', 'russkaya-piramida', 'pul', 'snuker']) && !is_paged()) {
        echo bm_grid_table();
        if (is_product_category('bilyardnye-stoly')) echo do_shortcode('[bm_room_calc]');
    }
}, 6);

/* ------------------------------------------------------------------ калькулятор бильярдной [bm_room_calc] */
add_shortcode('bm_room_calc', function ($atts) {
    $a = shortcode_atts(['game' => 'russkaya-piramida', 'mode' => 'card', 'l' => '6.0', 'w' => '4.5'], $atts);
    $grid = [];
    foreach ((array) get_option('bm_filters', []) as $f) if (!empty($f['grid'])) $grid[$f['grid']['game']][$f['grid']['size']] = home_url($f['url']);
    $data = [
        'default_game' => $a['game'],
        'games' => [
            'russkaya-piramida' => ['name' => 'Русская пирамида', 'cue' => 1.6, 'sizes' => [7 => [1.98, 0.99], 8 => [2.24, 1.12], 9 => [2.54, 1.27], 10 => [2.84, 1.42], 11 => [3.2, 1.6], 12 => [3.6, 1.8]]],
            'pul' => ['name' => 'Американский пул', 'cue' => 1.47, 'sizes' => [7 => [1.98, 0.99], 8 => [2.24, 1.12], 9 => [2.54, 1.27]]],
            'snuker' => ['name' => 'Снукер', 'cue' => 1.45, 'sizes' => [10 => [3.05, 1.52], 11 => [3.35, 1.68], 12 => [3.57, 1.78]]],
        ],
        'links' => ['grid' => $grid, 'tables' => bm_cat_url('bilyardnye-stoly'), 'transformers' => bm_cat_url('transformery-i-mini'),
            'short_cues' => bm_cat_url('kii'), 'zamer' => bm_page_url('kontakty') . '#zayavka'],
    ];
    wp_enqueue_script('bm-room-calc', BM_URI . '/assets/room-calc.js', [], filemtime(get_stylesheet_directory() . '/assets/room-calc.js'), ['strategy' => 'defer', 'in_footer' => true]);
    $games = '';
    foreach ($data['games'] as $k => $g) $games .= '<button type="button" data-game="' . esc_attr($k) . '" aria-pressed="' . ($k === $a['game'] ? 'true' : 'false') . '">' . esc_html($g['name']) . '</button>';
    $num = fn($n, $lbl, $v, $min, $max) => '<label class="rc-f"><span>' . $lbl . '</span><span class="rc-in"><input type="number" inputmode="decimal" name="' . $n . '" value="' . esc_attr($v) . '" min="' . $min . '" max="' . $max . '" step="0.1"><em>м</em></span><input type="range" name="r' . $n . '" value="' . esc_attr($v) . '" min="' . $min . '" max="' . $max . '" step="0.1" aria-label="' . $lbl . '"></label>';
    return '<div class="bm-rc bm-rc--' . esc_attr($a['mode']) . '"><script type="application/json">' . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>'
        . '<div class="rc-form"><div class="rc-games" role="group" aria-label="Игра">' . $games . '</div>'
        . '<div class="rc-dims">' . $num('L', 'Длина комнаты', $a['l'], 3, 12) . $num('W', 'Ширина комнаты', $a['w'], 2.5, 9) . '</div>'
        . '<div class="rc-result" aria-live="polite"></div></div>'
        . '<div class="rc-scene" tabindex="0" role="img" aria-label="3D-модель комнаты со столом. Поворачивайте мышью, пальцем или стрелками.">'
        . '<div class="rc-world"><div class="rc-floor"><span class="rc-dimL"></span><span class="rc-dimW"></span>'
        . '<div class="rc-zone rc-zone--short"></div><div class="rc-zone rc-zone--full"></div>'
        . '<div class="rc-table"><div class="rc-top"><i class="rc-felt"></i><i class="rc-cue"></i></div><b class="rc-s1"></b><b class="rc-s2"></b><b class="rc-s3"></b><b class="rc-s4"></b></div></div>'
        . '<div class="rc-wall rc-wall--back"></div><div class="rc-wall rc-wall--left"></div></div>'
        . '<span class="rc-hint">Покрутите модель · зелёная зона — место для кия, жёлтая — с укороченным кием</span></div></div>';
});

/* ------------------------------------------------------------------ статьи и страницы: ИИ-дружелюбная структура */
// 1) оглавление по H2 (якоря), 2) «Коротко», 3) FAQ-блок из bm_faq (+ FAQPage JSON-LD в плагине), 4) товары хаба, 5) дата и эксперт
add_filter('the_content', function ($c) {
    if (!is_singular(['post', 'page']) || !in_the_loop() || !is_main_query()) return $c;
    $id = get_the_ID();
    $is_post = get_post_type($id) === 'post';
    // якоря H2
    $toc = [];
    $c = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#su', function ($m) use (&$toc) {
        if (str_contains($m[1], 'woocommerce-loop-product__title')) return $m[0];
        $t = wp_strip_all_tags($m[2]);
        $slug = 'h-' . substr(sanitize_title($t), 0, 60);
        $toc[] = [$slug, $t];
        return '<h2' . (str_contains($m[1], 'id=') ? $m[1] : $m[1] . ' id="' . esc_attr($slug) . '"') . '>' . $m[2] . '</h2>';
    }, $c);
    $pre = '';
    if ($is_post) $pre .= '<p class="bm-meta">Обновлено: <time datetime="' . esc_attr(get_the_modified_date('c')) . '">' . esc_html(get_the_modified_date('d.m.Y')) . '</time> · Время чтения ≈ ' . max(2, (int) ceil(mb_strlen(wp_strip_all_tags($c)) / 1500)) . ' мин</p>';
    if (count($toc) >= 3) {
        $pre .= '<nav class="bm-toc" aria-label="Содержание"><b>Содержание</b><ol>';
        foreach ($toc as [$s, $t]) $pre .= '<li><a href="#' . esc_attr($s) . '">' . esc_html($t) . '</a></li>';
        $pre .= '</ol></nav>';
    }
    $post = '';
    $faq = json_decode((string) get_post_meta($id, 'bm_faq', true), true);
    if ($faq && !str_contains($c, 'class="bm-faq"')) {
        $post .= '<h2 id="faq">Частые вопросы</h2><div class="bm-faq">';
        foreach ($faq as $q) $post .= '<details><summary>' . esc_html($q[0]) . '</summary><p>' . esc_html($q[1]) . '</p></details>';
        $post .= '</div>';
    }
    if ($is_post) {
        $cat = get_the_category($id)[0] ?? null;
        $map = ['stoly-i-pomeshchenie' => 'bilyardnye-stoly', 'montazh-peretyazhka-remont' => 'sukno', 'kii-i-vybor' => 'kii', 'sukno-i-shary' => 'shary', 'nakleyki-mel-uhod' => 'nakleyki-i-kolpachki', 'interier-i-igroteka' => 'svetilniki', 'biznes-kluby-brendy' => 'bilyardnye-stoly', 'pravila-i-obuchenie' => 'kii'];
        if ($cat && isset($map[$cat->slug])) $post .= '<h2 id="tovary">Товары по теме</h2>' . do_shortcode('[products limit="4" columns="4" category="' . $map[$cat->slug] . '" orderby="popularity"]');
        $post .= '<aside class="bm-expert"><b>Проверил мастер BilMaster</b><span>Статья проверена мастером по сборке и перетяжке бильярдных столов. Есть вопрос? <a href="' . esc_url(bm_page_url('kontakty')) . '#zayavka">Спросите мастера</a>.</span></aside>';
    }
    return $pre . $c . $post;
}, 20);

/* ------------------------------------------------------------------ WooCommerce */
// Товары без цены в источнике: «Цена по запросу» + кнопка запроса вместо «Читать далее»
add_filter('woocommerce_get_price_html', fn($h, $p) => ($p->get_price() === '' ? '<span class="bm-onreq">Цена по запросу</span>' : $h), 10, 2);
add_filter('woocommerce_loop_add_to_cart_link', function ($html, $p) {
    return $p->get_price() === '' ? '<a class="button bm-btn--ghost" href="' . esc_url(get_permalink($p->get_id())) . '">Запросить цену</a>' : $html;
}, 10, 2);
// Schema Product — только для основного товара карточки (не для сопутствующих в лентах)
add_action('wp', function () {
    if (!is_product() || !function_exists('WC') || !WC()->structured_data) return;
    remove_action('woocommerce_shop_loop', [WC()->structured_data, 'generate_product_data'], 10);
    remove_action('woocommerce_single_product_summary', [WC()->structured_data, 'generate_product_data'], 60);
});
add_action('woocommerce_after_single_product', function () {
    global $product;
    if (!$product) return;
    if ($product->get_price() !== '' && WC()->structured_data) { WC()->structured_data->generate_product_data($product); return; }
    // Цена по запросу: Product без Offer (цену не выдумываем)
    $d = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->get_name(), 'url' => get_permalink($product->get_id()),
        'sku' => $product->get_sku(), 'description' => wp_trim_words(wp_strip_all_tags($product->get_description()), 40)];
    if ($img = wp_get_attachment_url($product->get_image_id())) $d['image'] = $img;
    if ($b = $product->get_meta('_bm_brand')) $d['brand'] = ['@type' => 'Brand', 'name' => $b];
    if ($e = $product->get_meta('_bm_ean')) $d['gtin13'] = $e;
    echo '<script type="application/ld+json">' . wp_json_encode(array_filter($d), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
}, 1);
add_filter('loop_shop_per_page', fn() => 24);
add_filter('woocommerce_product_loop_start', fn($h) => str_replace('class="products', 'class="products bm-grid', $h));
// кнопка «Купить в 1 клик» на карточке
add_action('woocommerce_after_add_to_cart_button', function () {
    echo '<a class="bm-btn bm-btn--ghost bm-oneclick" href="' . esc_url(bm_page_url('kontakty')) . '#zayavka">Купить в 1 клик</a>';
});
// Сопутствующие: сначала из связей (cross-sell), потом related
add_filter('woocommerce_output_related_products_args', fn($a) => array_merge($a, ['posts_per_page' => 4, 'columns' => 4]));
// убрать вкладку отзывов; добавить «Доставка и оплата»
add_filter('woocommerce_product_tabs', function ($tabs) {
    unset($tabs['reviews']);
    $tabs['additional_information']['title'] = 'Характеристики';
    $tabs['bm_delivery'] = ['title' => 'Доставка и оплата', 'priority' => 30, 'callback' => function () {
        echo '<p><b>Москва и МО</b> — собственная доставка, подъём и сборка. <b>Регионы</b> — СДЭК, ПЭК, Деловые Линии, крупногабарит в обрешётке со страховкой.</p><p>Оплата картой, через СБП, наличными при получении или по счёту для юрлиц.</p>';
    }];
    return $tabs;
}, 20);
