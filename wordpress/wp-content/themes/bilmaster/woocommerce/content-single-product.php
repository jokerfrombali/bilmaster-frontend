<?php
/**
 * Карточка товара по ТЗ: компактный первый экран в 3 колонки.
 * Сверху H1 + артикул + бренд + статус; слева галерея (contain); центр — 7 характеристик + доставка;
 * справа sticky: цена, «В корзину», «Купить в 1 клик», оплата. Ниже вкладки, гид из блога, сопутствующие.
 */
defined('ABSPATH') || exit;
global $product;
do_action('woocommerce_before_single_product');
if (post_password_required()) { echo get_the_password_form(); return; }

$brand_term = wc_get_product_terms($product->get_id(), 'pa_brand');
$brand_name = $product->get_meta('_bm_brand');
$specs = [];
foreach ($product->get_attributes() as $a) {
    if ($a->get_name() === 'pa_brand') continue;
    $label = wc_attribute_label($a->get_name());
    $val = $a->is_taxonomy() ? implode(', ', wc_get_product_terms($product->get_id(), $a->get_name(), ['fields' => 'names'])) : implode(', ', $a->get_options());
    if ($val !== '' && $label !== 'Производитель') $specs[] = [$label, $val];
}
$hub = (int) $product->get_meta('_bm_hub');
$is_table = has_term('bilyardnye-stoly', 'product_cat', $product->get_id()) || array_intersect(wp_list_pluck(get_the_terms($product->get_id(), 'product_cat') ?: [], 'parent'), [get_term_by('slug', 'bilyardnye-stoly', 'product_cat')->term_id ?? -1]);
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('bm-wrap bm-product', $product); ?>>
	<?php if (function_exists('yoast_breadcrumb')) yoast_breadcrumb('<div class="bm-crumbs">', '</div>'); ?>
	<h1 class="bm-ptitle"><?php the_title(); ?></h1>
	<div class="bm-pmeta">
		<?php if ($product->get_sku()) echo '<span>Артикул: <b>' . esc_html($product->get_sku()) . '</b></span>'; ?>
		<?php if ($brand_name) echo '<span>Бренд: ' . ($brand_term ? '<a href="' . esc_url(get_term_link($brand_term[0])) . '"><b>' . esc_html($brand_name) . '</b></a>' : '<b>' . esc_html($brand_name) . '</b>') . '</span>'; ?>
		<span class="bm-stock <?php echo $product->is_in_stock() ? 'is-in' : 'is-out'; ?>">● <?php echo $product->is_in_stock() ? 'В наличии' : 'Под заказ'; ?></span>
		<?php if ($ean = $product->get_meta('_bm_ean')) echo '<span>EAN-13: ' . esc_html($ean) . '</span>'; ?>
	</div>

	<div class="bm-pgrid">
		<div class="bm-pgal"><?php woocommerce_show_product_images(); ?></div>

		<div class="bm-pspecs">
			<h2>Основные характеристики</h2>
			<dl><?php foreach (array_slice($specs, 0, 7) as [$k, $v]) echo '<dt>' . esc_html($k) . '</dt><dd>' . esc_html($v) . '</dd>'; ?></dl>
			<?php if (count($specs) > 7) echo '<a class="bm-more" href="#tab-title-additional_information" data-bm-tab="additional_information">Все характеристики →</a>'; ?>
			<ul class="bm-dlv">
				<li><?php echo bm_icon('truck'); ?><span><b>Доставка по Москве и МО</b> — собственная служба<?php echo $is_table ? ', подъём и сборка' : ''; ?></span></li>
				<li><?php echo bm_icon('parts'); ?><span><b>Самовывоз</b> из шоурума в Москве</span></li>
				<li><?php echo bm_icon('tools'); ?><span><?php echo $is_table ? '<b>Сборка и выверка плиты</b> нашими мастерами — <a href="' . esc_url(bm_page_url('uslugi/sborka-i-ustanovka-stola')) . '">условия</a>' : '<b>Доставка по России</b> — СДЭК, ПЭК, Деловые Линии'; ?></span></li>
			</ul>
		</div>

		<aside class="bm-buy">
			<div class="bm-price"><?php woocommerce_template_single_price(); ?></div>
			<?php woocommerce_template_single_add_to_cart(); ?>
			<div class="bm-pay"><small>Способы оплаты</small><span>Карта</span><span>СБП</span><span>Наличные</span><span>Безнал для юрлиц</span></div>
			<ul class="bm-guar"><li>Оригинальная продукция</li><li>Проверка при получении</li><li>Гарантия производителя</li></ul>
		</aside>
	</div>

	<?php if ($hub && ($h = get_term($hub, 'category')) && !is_wp_error($h)) : ?>
		<a class="bm-guide" href="<?php echo esc_url(get_term_link($h)); ?>"><span>Гид по выбору</span><b><?php echo esc_html($h->name); ?> →</b></a>
	<?php endif; ?>

	<div class="bm-ptabs"><?php woocommerce_output_product_data_tabs(); ?></div>
	<?php woocommerce_upsell_display(4, 4); ?>
	<?php
	$cross = $product->get_cross_sell_ids();
	if ($cross) {
		echo '<section class="bm-sec"><div class="bm-sech"><h2>С этим товаром покупают</h2></div>' . do_shortcode('[products ids="' . implode(',', array_map('intval', $cross)) . '" columns="4" limit="4"]') . '</section>';
	} else {
		woocommerce_output_related_products();
	}
	?>
</div>
<?php do_action('woocommerce_after_single_product');
