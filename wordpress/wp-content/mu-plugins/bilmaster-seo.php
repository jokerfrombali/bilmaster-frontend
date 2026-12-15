<?php
/**
 * Plugin Name: BilMaster SEO
 * Description: SEO-структура по ТЗ: 125 статических SEO-посадочных фильтров, бренд-лендинги /brands/, noindex фасетов,
 *              robots.txt, JSON-LD (Product, Service, LocalBusiness, Article, FAQPage), 301 для объединённых дублей, перелинковка.
 */
defined('ABSPATH') || exit;

/* ------------------------------------------------------------------ таксономия SEO-фильтров */
add_action('init', function () {
    register_taxonomy('bm_filter', ['product'], [
        'label' => 'SEO-фильтры', 'public' => true, 'publicly_queryable' => true, 'show_ui' => true, 'show_in_menu' => true,
        'show_in_nav_menus' => false, 'show_tagcloud' => false, 'hierarchical' => false, 'rewrite' => false, 'query_var' => 'bm_filter',
        'show_admin_column' => false,
    ]);
    // Статические посадочные из листа 03: /catalog/<категория>/<фильтр>/
    foreach ((array) get_option('bm_filters', []) as $slug => $f) {
        $path = trim($f['url'], '/');
        add_rewrite_rule('^' . preg_quote($path, '#') . '/page/([0-9]+)/?$', 'index.php?bm_filter=' . $slug . '&paged=$matches[1]', 'top');
        add_rewrite_rule('^' . preg_quote($path, '#') . '/?$', 'index.php?bm_filter=' . $slug, 'top');
    }
    // Блог: /blog/<хаб>/ и /blog/<хаб>/<статья>/
    add_rewrite_rule('^blog/([^/]+)/page/([0-9]+)/?$', 'index.php?category_name=$matches[1]&paged=$matches[2]', 'top');
    add_rewrite_rule('^blog/([^/]+)/([^/]+)/?$', 'index.php?name=$matches[2]', 'top');
    add_rewrite_rule('^blog/([^/]+)/?$', 'index.php?category_name=$matches[1]', 'top');
}, 20);

// Бренд-лендинги на pa_brand: /brands/<slug>/
add_filter('woocommerce_taxonomy_args_pa_brand', function ($args) {
    $args['rewrite'] = ['slug' => 'brands', 'with_front' => false, 'hierarchical' => false];
    $args['public'] = true;
    return $args;
});

function bm_filter_current() {
    if (!is_tax('bm_filter')) return null;
    $slug = get_query_var('bm_filter');
    $all = get_option('bm_filters', []);
    return isset($all[$slug]) ? $all[$slug] + ['slug' => $slug] : null;
}
add_filter('term_link', function ($link, $term, $tax) {
    if ($tax === 'bm_filter') {
        $all = get_option('bm_filters', []);
        if (isset($all[$term->slug])) return home_url($all[$term->slug]['url']);
    }
    return $link;
}, 10, 3);

/* ------------------------------------------------------------------ H1 категорий/фильтров/брендов */
add_filter('woocommerce_page_title', function ($title) {
    if ($f = bm_filter_current()) return $f['h1'];
    if (is_product_taxonomy()) {
        $h1 = get_term_meta(get_queried_object_id(), 'bm_h1', true);
        if ($h1) return $h1;
    }
    if (is_shop()) return get_option('bm_catalog_h1', $title);
    return $title;
});
add_filter('get_the_archive_title', function ($t) {
    if ($f = bm_filter_current()) return $f['h1'];
    if (is_product_taxonomy() && ($h1 = get_term_meta(get_queried_object_id(), 'bm_h1', true))) return $h1;
    if (is_category() && ($h1 = get_term_meta(get_queried_object_id(), 'bm_h1', true))) return $h1;
    return $t;
}, 20);

/* ------------------------------------------------------------------ Yoast: title / desc / canonical / robots */
function bm_facet_query() {
    foreach (array_keys($_GET) as $k) {
        if (strpos($k, 'filter_') === 0 || in_array($k, ['orderby', 'min_price', 'max_price', 'query_type', 'rating_filter', 'add-to-cart', 's'], true)) return true;
    }
    return false;
}
function bm_clean_archive_url() {
    if ($f = bm_filter_current()) return home_url($f['url']);
    if (is_shop()) return get_permalink(wc_get_page_id('shop'));
    if (is_product_taxonomy() || is_category()) return get_term_link(get_queried_object());
    return null;
}
add_filter('wpseo_title', function ($t) { if ($f = bm_filter_current()) return $f['title']; return $t; });
add_filter('wpseo_metadesc', function ($d) { if ($f = bm_filter_current()) return $f['desc']; return $d; });
add_filter('wpseo_opengraph_title', function ($t) { if ($f = bm_filter_current()) return $f['title']; return $t; });
add_filter('wpseo_canonical', function ($c) {
    if (bm_facet_query() && ($u = bm_clean_archive_url())) return $u;   // фасет → canonical на родителя
    if ($f = bm_filter_current()) {
        $p = max(1, (int) get_query_var('paged'));
        return home_url($f['url']) . ($p > 1 ? 'page/' . $p . '/' : '');
    }
    return $c;
});
function bm_filter_count($f) {
    $t = get_term((int) ($f['term_id'] ?? 0), 'bm_filter');
    return ($t && !is_wp_error($t)) ? (int) $t->count : 0;
}
add_filter('wpseo_robots', function ($r) {
    if (bm_facet_query()) return 'noindex, follow';
    if (($f = bm_filter_current()) && bm_filter_count($f) === 0) return 'noindex, follow';  // пустая ячейка сетки — до появления товаров
    if (is_cart() || is_checkout() || is_account_page() || is_search()) return 'noindex, nofollow';
    return $r;
});
// Хлебные крошки фильтра: Главная › Каталог › Категория › Фильтр
add_filter('wpseo_breadcrumb_links', function ($links) {
    $f = bm_filter_current();
    if (!$f) return $links;
    $out = [['url' => home_url('/'), 'text' => 'Главная'], ['url' => get_permalink(wc_get_page_id('shop')), 'text' => 'Каталог']];
    $term = get_term((int) $f['parent_term'], 'product_cat');
    if ($term && !is_wp_error($term)) {
        foreach (array_reverse(get_ancestors($term->term_id, 'product_cat')) as $a) {
            $at = get_term($a, 'product_cat');
            $out[] = ['url' => get_term_link($at), 'text' => $at->name];
        }
        $out[] = ['url' => get_term_link($term), 'text' => $term->name];
    }
    $out[] = ['url' => home_url($f['url']), 'text' => $f['h1']];
    return $out;
});
// Фильтры в собственном sitemap Yoast
add_filter('wpseo_sitemap_exclude_taxonomy', function ($ex, $tax) { return $tax === 'bm_filter' ? true : $ex; }, 10, 2);
add_action('init', function () {
    global $wpseo_sitemaps;
    if (empty($wpseo_sitemaps) || !method_exists($wpseo_sitemaps, 'register_sitemap')) return;
    $wpseo_sitemaps->register_sitemap('bm-filters', function () {
        global $wpseo_sitemaps;
        $x = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ((array) get_option('bm_filters', []) as $f) if (bm_filter_count($f) > 0) $x .= '<url><loc>' . esc_url(home_url($f['url'])) . '</loc></url>';
        $wpseo_sitemaps->set_sitemap($x . '</urlset>');
    });
}, 20);
add_filter('wpseo_sitemap_index', function ($xml) {
    return $xml . '<sitemap><loc>' . esc_url(home_url('/bm-filters-sitemap.xml')) . '</loc><lastmod>' . esc_html(gmdate('c')) . '</lastmod></sitemap>';
});

/* ------------------------------------------------------------------ robots.txt */
add_filter('robots_txt', function ($out, $public) {
    $sitemap = home_url('/sitemap_index.xml');
    return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /cart/\nDisallow: /checkout/\nDisallow: /my-account/\n"
        . "Disallow: /*?s=\nDisallow: /*&s=\nDisallow: /*?add-to-cart=\nDisallow: /*?orderby=\nDisallow: /*&orderby=\nDisallow: /*?filter_\nDisallow: /*&filter_\n"
        . "Disallow: /*?min_price=\nDisallow: /*?max_price=\nDisallow: /*?query_type\n\nSitemap: {$sitemap}\n";
}, 99, 2);

/* ------------------------------------------------------------------ 301: объединённые дубли, старые URL */
add_action('template_redirect', function () {
    if (!is_404()) return;
    $path = '/' . trim(wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') . '/';
    $map = get_option('bm_redirects', []);
    if (isset($map[$path])) { wp_safe_redirect(home_url($map[$path]), 301); exit; }
});

/* ------------------------------------------------------------------ Schema.org */
// Product: + GTIN-13 и бренд; никаких отзывов и рейтингов
add_filter('woocommerce_structured_data_product', function ($m, $product) {
    unset($m['aggregateRating'], $m['review']);
    $ean = $product->get_meta('_bm_ean');
    if ($ean) $m['gtin13'] = $ean;
    $brand = $product->get_meta('_bm_brand');
    if ($brand) $m['brand'] = ['@type' => 'Brand', 'name' => $brand];
    return $m;
}, 10, 2);
add_filter('pre_option_woocommerce_enable_reviews', fn() => 'no');

function bm_ld($data) { echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n"; }
function bm_business() {
    return ['@type' => 'LocalBusiness', '@id' => home_url('/#business'), 'name' => get_bloginfo('name'), 'url' => home_url('/'),
        'telephone' => get_option('bm_phone', '+7 (495) 000-00-00'), 'priceRange' => '₽₽',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Москва', 'addressCountry' => 'RU'], 'areaServed' => ['Москва', 'Московская область', 'Россия']];
}
add_action('wp_head', function () {
    if (is_front_page() || is_page('kontakty')) bm_ld(['@context' => 'https://schema.org'] + bm_business());
    if (is_singular() && ($faq = get_post_meta(get_queried_object_id(), 'bm_faq', true))) {
        $faq = json_decode($faq, true);
        if ($faq) bm_ld(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq)]);
    }
    if (is_page() && get_post_meta(get_queried_object_id(), 'bm_service', true)) {
        $id = get_queried_object_id();
        bm_ld(['@context' => 'https://schema.org', '@type' => 'Service', 'name' => get_the_title($id), 'serviceType' => get_the_title($id),
            'provider' => bm_business(), 'areaServed' => ['Москва', 'Московская область'], 'url' => get_permalink($id)]);
    }
    // Article для статей выводит Yoast (с автором и датами) — свой не дублируем
    if ((is_product_taxonomy() || is_shop()) && !bm_facet_query()) {
        bm_ld(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => wp_strip_all_tags(woocommerce_page_title(false)), 'url' => bm_clean_archive_url()]);
    }
}, 30);

/* ------------------------------------------------------------------ перелинковка (лист 08) */
// Категория: теговое облако SEO-фильтров над листингом
add_action('woocommerce_before_shop_loop', function () {
    if (!is_product_category() && !bm_filter_current()) return;
    $term_id = ($f = bm_filter_current()) ? (int) $f['parent_term'] : get_queried_object_id();
    $chips = [];
    foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => $term_id, 'hide_empty' => false]) as $c) $chips[] = '<a class="bm-chip" href="' . esc_url(get_term_link($c)) . '">' . esc_html($c->name) . '</a>';
    foreach ((array) get_option('bm_filters', []) as $slug => $x) {
        if ((int) $x['parent_term'] !== $term_id) continue;
        $on = ($f && $f['slug'] === $slug) ? ' is-on' : '';
        $chips[] = '<a class="bm-chip' . $on . '" href="' . esc_url(home_url($x['url'])) . '">' . esc_html($x['label']) . '</a>';
    }
    if ($chips) echo '<nav class="bm-chips" aria-label="Подборки">' . implode('', $chips) . '</nav>';
}, 5);
// Категория: «Полезные статьи по выбору» под листингом (статьи хаба)
add_action('woocommerce_after_shop_loop', function () {
    $term_id = ($f = bm_filter_current()) ? (int) $f['parent_term'] : (is_product_category() ? get_queried_object_id() : 0);
    if (!$term_id) return;
    $hub = (int) get_term_meta($term_id, 'bm_hub', true);
    if (!$hub) return;
    $posts = get_posts(['cat' => $hub, 'numberposts' => 3, 'post_status' => 'publish']);
    $hubterm = get_term($hub, 'category');
    echo '<section class="bm-guides"><h2>Полезные статьи по выбору</h2><ul>';
    foreach ($posts as $p) echo '<li><a href="' . esc_url(get_permalink($p)) . '">' . esc_html(get_the_title($p)) . '</a></li>';
    if ($hubterm && !is_wp_error($hubterm)) echo '<li><a href="' . esc_url(get_term_link($hubterm)) . '">Все гиды: ' . esc_html($hubterm->name) . ' →</a></li>';
    echo '</ul></section>';
}, 30);
// SEO-текст категории под листингом (описание термина)
add_action('woocommerce_after_shop_loop', function () {
    if (bm_filter_current() || !is_product_taxonomy() || is_paged()) return;
    $d = term_description();
    if ($d) echo '<section class="bm-seo-text">' . wp_kses_post($d) . '</section>';
}, 40);
remove_action('woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10);

// Служебные страницы WooCommerce — вне sitemap
add_filter('wpseo_exclude_from_sitemap_by_post_ids', function ($ids) {
    return array_merge((array) $ids, array_filter([wc_get_page_id('cart'), wc_get_page_id('checkout'), wc_get_page_id('myaccount')]));
});

// Пустая посадочная «игра × размер»: подбор под заказ + калькулятор + соседние размеры
add_action('woocommerce_no_products_found', function () {
    $f = bm_filter_current();
    if (!$f || empty($f['grid'])) return;
    $near = [];
    foreach ((array) get_option('bm_filters', []) as $x) {
        if (!empty($x['grid']) && $x['grid']['game'] === $f['grid']['game'] && $x['url'] !== $f['url'] && bm_filter_count($x) > 0) $near[] = '<a class="bm-chip" href="' . esc_url(home_url($x['url'])) . '">' . esc_html($x['label']) . '</a>';
    }
    echo '<div class="bm-empty"><h2>Привезём под заказ</h2><p>Столы этого размера сейчас поставляем под заказ: подберём модель, материал и плиту, доставим и соберём. Рассчитайте, поместится ли стол в вашу комнату.</p>'
        . ($near ? '<nav class="bm-chips">В наличии: ' . implode('', $near) . '</nav>' : '')
        . '<a class="bm-btn" href="' . esc_url(home_url('/kontakty/#zayavka')) . '">Заказать подбор</a></div>' . do_shortcode('[bm_room_calc game="' . esc_attr($f['grid']['game']) . '"]');
}, 5);
