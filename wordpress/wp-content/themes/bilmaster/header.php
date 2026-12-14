<!doctype html>
<html <?php language_attributes(); ?><?php echo function_exists('blocksy_html_attr') ? blocksy_html_attr() : ''; ?>>
<head>
	<?php do_action('blocksy:head:start'); ?>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, viewport-fit=cover">
	<?php wp_head(); ?>
	<?php do_action('blocksy:head:end'); ?>
</head>
<body <?php body_class('bm'); ?> <?php echo function_exists('blocksy_body_attr') ? blocksy_body_attr() : ''; ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#main">Перейти к содержимому</a>
<div id="main-container">
<div class="bm-strip"><div class="bm-wrap">
	<span><b>Бильярдные столы</b> в шоуруме</span><span><b>Перетяжка за 1 день</b></span><span>Москва · ежедневно 9:00–21:00</span>
	<span class="bm-sp"></span>
	<a href="<?php echo esc_url(bm_page_url('dostavka-i-oplata')); ?>">Доставка и оплата</a>
	<a href="<?php echo esc_url(bm_page_url('opt-i-kluby')); ?>">Опт и клубы</a>
	<a href="<?php echo esc_url(home_url('/blog/')); ?>">Блог</a>
	<a href="<?php echo esc_url(bm_page_url('kontakty')); ?>">Контакты</a>
</div></div>
<header class="bm-header">
	<div class="bm-wrap bm-hrow">
		<a class="bm-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="BilMaster — на главную"><i>BM</i><span>BilMaster<small>бильярдные столы и сервис</small></span></a>
		<button class="bm-catbtn" type="button" data-bm-toggle="bm-mega" aria-expanded="false" aria-controls="bm-mega"><?php echo bm_icon('menu'); ?><span>Каталог</span></button>
		<form class="bm-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
			<input type="search" name="s" placeholder="Поиск: стол 12 футов, сукно 760, кий…" aria-label="Поиск по каталогу" value="<?php echo esc_attr(get_search_query()); ?>">
			<input type="hidden" name="post_type" value="product">
			<button aria-label="Найти"><?php echo bm_icon('search'); ?></button>
		</form>
		<div class="bm-hphone"><a href="<?php echo esc_attr(bm_tel()); ?>"><?php echo esc_html(bm_phone()); ?></a><small>Бесплатный выезд мастера на замер</small></div>
		<a class="bm-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Корзина"><?php echo bm_icon('cart'); ?><em class="bm-cart-n"><?php echo (int) (WC()->cart ? WC()->cart->get_cart_contents_count() : 0); ?></em></a>
	</div>
	<nav class="bm-nav" aria-label="Главное меню"><div class="bm-wrap">
		<?php
		if (has_nav_menu('bm_primary')) {
			wp_nav_menu(['theme_location' => 'bm_primary', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1]);
		} else {
			foreach (bm_primary_items() as $it) echo '<a class="' . (!empty($it[2]) ? 'is-pri' : '') . '" href="' . esc_url($it[0]) . '">' . esc_html($it[1]) . '</a>';
		}
		?>
	</div></nav>
	<div class="bm-mega" id="bm-mega" hidden><div class="bm-wrap">
		<?php
		$tops = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order', 'exclude' => [get_option('default_product_cat')]]);
		echo '<div class="bm-mega-col"><b>Бильярдные столы</b>';
		foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => get_term_by('slug', 'bilyardnye-stoly', 'product_cat')->term_id ?? 0, 'hide_empty' => false]) as $t) echo '<a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>';
		foreach ((array) get_option('bm_filters', []) as $f) if (preg_match('#bilyardnye-stoly/.*-futov/$#', $f['url'])) echo '<a href="' . esc_url(home_url($f['url'])) . '">' . esc_html($f['label']) . '</a>';
		echo '</div><div class="bm-mega-col"><b>Услуги</b>';
		foreach (bm_services() as $s) echo '<a href="' . esc_url(get_permalink($s)) . '">' . esc_html(get_post_meta($s->ID, 'bm_short', true) ?: get_the_title($s)) . ' <small>' . esc_html(get_post_meta($s->ID, 'bm_from', true)) . '</small></a>';
		echo '</div><div class="bm-mega-col"><b>Кии</b>';
		foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => get_term_by('slug', 'kii', 'product_cat')->term_id ?? 0, 'hide_empty' => false]) as $t) echo '<a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>';
		echo '</div><div class="bm-mega-col"><b>Всё для бильярда</b>';
		foreach ($tops as $t) if (!in_array($t->slug, ['bilyardnye-stoly', 'kii'], true)) echo '<a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>';
		echo '</div>';
		?>
	</div></div>
</header>
<?php do_action('blocksy:content:before'); ?>
<main id="main" <?php echo function_exists('blocksy_main_attr') ? blocksy_main_attr() : ''; ?>>
<?php
do_action('blocksy:content:top');
if (function_exists('blocksy_before_current_template')) blocksy_before_current_template();
if (!is_front_page() && function_exists('yoast_breadcrumb') && !is_product()) yoast_breadcrumb('<div class="bm-wrap bm-crumbs">', '</div>');
