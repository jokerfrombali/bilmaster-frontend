<?php
/**
 * Главная (PG-001): 1) бильярдные столы → 2) перетяжка и услуги → 3) кии → 4) всё остальное.
 */
get_header();
$tables = get_term_by('slug', 'bilyardnye-stoly', 'product_cat');
$kii = get_term_by('slug', 'kii', 'product_cat');
$peret = get_page_by_path('uslugi/peretyazhka-sukna');
$sborka = get_page_by_path('uslugi/sborka-i-ustanovka-stola');
$filters = (array) get_option('bm_filters', []);
$size_filters = array_filter($filters, fn($f) => preg_match('#bilyardnye-stoly/.*-futov/$#', $f['url']));
uasort($size_filters, fn($a, $b) => (int) $b['label'] <=> (int) $a['label']);
$A = BM_URI . '/assets/';
?>
<div class="bm-wrap">
	<section class="bm-hero">
		<div class="bm-slide" style="--hero:url(<?php echo esc_url($A . 'room.jpg'); ?>);--hero-sm:url(<?php echo esc_url($A . 'room-sm.jpg'); ?>)">
			<span class="bm-tag">Шоурум в Москве</span>
			<h1>Бильярдные столы 7–12 футов с&nbsp;доставкой и&nbsp;сборкой</h1>
			<p>Русская пирамида, пул и снукер. Плита из сланца, массив дуба и ясеня. Сборка и выверка плиты — нашими мастерами.</p>
			<div class="bm-heroact">
				<a class="bm-btn bm-btn--pop" href="<?php echo esc_url(get_term_link($tables)); ?>">Выбрать стол →</a>
				<button type="button" class="bm-btn bm-btn--line" data-bm-calc-open aria-controls="bm-calc">Рассчитать комнату в 3D</button>
			</div>
			<span class="bm-phtag">Русская пирамида · 12 футов</span>
		</div>
		<div class="bm-side">
			<a class="bm-promo bm-promo--a" style="--bg:url(<?php echo esc_url($A . 'service-sm.jpg'); ?>)" href="<?php echo esc_url(get_permalink($peret)); ?>">
				<span class="bm-tag bm-tag--red">За 1 день</span><h2>Перетяжка стола <?php echo esc_html(get_post_meta($peret->ID ?? 0, 'bm_from', true)); ?></h2><p>Выезд мастера по Москве и МО, сукно Iwan Simonis, Hainsworth, Eurosprint</p>
			</a>
			<a class="bm-promo bm-promo--b" style="--bg:url(<?php echo esc_url($A . 'service-sm.jpg'); ?>)" href="<?php echo esc_url(get_permalink($sborka)); ?>">
				<h2>Сборка и ремонт столов</h2><p>Выверка плиты 0,1 мм, замена резины и луз</p>
			</a>
		</div>
	</section>

	<details class="bm-calcbox" id="bm-calc">
		<summary>
			<span class="bm-calcbox-ico" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"><path d="M6 18 24 8l18 10-18 10z"/><path d="M6 18v14l18 10V28M42 18v14L24 42"/><path d="M17 19l7-4 7 4-7 4z" fill="currentColor" opacity=".35"/></svg></span>
			<span class="bm-calcbox-t"><b>Поместится ли стол в вашу комнату?</b><small>Введите размеры помещения — покажем бильярдную в 3D и подскажем размер стола и длину кия</small></span>
			<span class="bm-calcbox-btn">Рассчитать в 3D</span>
		</summary>
		<div class="bm-calcbox-body"><?php echo do_shortcode('[bm_room_calc]'); ?></div>
	</details>

	<div class="bm-adv">
		<div><?php echo bm_icon('table'); ?><span><b><?php echo bm_cat_total($tables); ?> столов</b>в шоуруме и под заказ</span></div>
		<div><?php echo bm_icon('cloth'); ?><span><b>Перетяжка за 1 день</b>своя бригада мастеров</span></div>
		<div><?php echo bm_icon('truck'); ?><span><b>Доставка и сборка</b>по Москве и всей РФ</span></div>
		<div><?php echo bm_icon('shield'); ?><span><b>Гарантия</b>на столы и работы</span></div>
	</div>

	<section class="bm-dir" aria-label="Направления">
		<a href="<?php echo esc_url(get_term_link($tables)); ?>" style="--img:url(<?php echo esc_url($A . 'room-sm.jpg'); ?>)"><em><?php echo bm_cat_total($tables); ?> моделей</em><small>01 · Продажа</small><b>Бильярдные столы</b><span>Пирамида, пул, снукер, трансформеры. Доставка и сборка.</span></a>
		<a href="<?php echo esc_url(bm_page_url('uslugi')); ?>" style="--img:url(<?php echo esc_url($A . 'service-sm.jpg'); ?>)"><em><?php echo esc_html(get_post_meta($peret->ID ?? 0, 'bm_from', true)); ?></em><small>02 · Сервис</small><b>Перетяжка и услуги</b><span>Перетяжка сукна, сборка, ремонт резины и луз, перевозка.</span></a>
		<a href="<?php echo esc_url(get_term_link($kii)); ?>" style="--img:url(<?php echo esc_url($A . 'balls.jpg'); ?>)"><em><?php echo bm_cat_total($kii); ?> киев</em><small>03 · Игрокам</small><b>Кии и аксессуары</b><span>Кии, шары, сукно, наклейки, мел и уход.</span></a>
	</section>

	<section class="bm-sec">
		<div class="bm-sech"><h2>Бильярдные столы</h2><a href="<?php echo esc_url(get_term_link($tables)); ?>">Все столы →</a></div>
		<nav class="bm-chips">
			<?php foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => $tables->term_id, 'hide_empty' => false]) as $t) echo '<a class="bm-chip" href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>'; ?>
		</nav>
		<?php echo bm_grid_table(); ?>
		<?php echo do_shortcode('[products limit="8" columns="4" category="bilyardnye-stoly" orderby="price" order="DESC"]'); ?>
	</section>

	<section class="bm-sec bm-band" style="--bg:url(<?php echo esc_url($A . 'service.jpg'); ?>)">
		<div>
			<h2>Перетяжка, сборка и ремонт столов</h2>
			<p>Своя сервисная бригада. Выезд по Москве и МО в день обращения, работа за 1 день, гарантия.</p>
			<a class="bm-btn bm-btn--white" href="<?php echo esc_url(get_permalink($peret)); ?>">Цены на перетяжку</a>
			<div class="bm-ptmini">
				<?php foreach ([['7', 19900], ['8', 21900], ['9', 23900], ['10', 27900], ['11', 30900], ['12', 33900]] as $r) echo '<a href="' . esc_url(get_permalink($peret)) . '"><b>' . $r[0] . ' фт</b><span>от ' . number_format($r[1], 0, ',', ' ') . ' ₽</span></a>'; ?>
			</div><small>Перетяжка «под ключ» с сукном Eurosprint</small>
		</div>
		<div class="bm-svc">
			<?php foreach (bm_services() as $s) echo '<a href="' . esc_url(get_permalink($s)) . '">' . bm_icon(bm_services_icon($s->post_name)) . '<b>' . esc_html(get_post_meta($s->ID, 'bm_short', true) ?: get_the_title($s)) . '</b><span>' . esc_html(get_post_meta($s->ID, 'bm_from', true)) . '</span></a>'; ?>
			<a href="<?php echo esc_url(bm_page_url('opt-i-kluby')); ?>"><?php echo bm_icon('rack'); ?><b>Обслуживание клубов</b><span>по договору</span></a>
		</div>
	</section>

	<section class="bm-sec">
		<div class="bm-kb" style="--bg:url(<?php echo esc_url($A . 'balls.jpg'); ?>)"><div><h2>Бильярдные кии</h2><p>Для пирамиды, пула и снукера. Подбор под руку в шоуруме, замена наклейки за 30 минут.</p></div><a class="bm-btn bm-btn--pop" href="<?php echo esc_url(get_term_link($kii)); ?>">Все кии →</a></div>
		<nav class="bm-chips">
			<?php foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => $kii->term_id, 'hide_empty' => false]) as $t) echo '<a class="bm-chip" href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>'; ?>
			<a class="bm-chip" href="<?php echo esc_url(bm_page_url('uslugi/remont-kiev-zamena-nakleyki')); ?>">Замена наклейки</a>
		</nav>
		<?php echo do_shortcode('[products limit="4" columns="4" category="kii" orderby="price" order="DESC"]'); ?>
	</section>

	<section class="bm-sec">
		<div class="bm-sech"><h2>Всё для бильярда</h2><a href="<?php echo esc_url(home_url('/catalog/')); ?>">Весь каталог →</a></div>
		<div class="bm-cats">
			<?php
			$tops = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order', 'exclude' => [get_option('default_product_cat')]]);
			foreach ($tops as $t) {
				if (in_array($t->slug, ['bilyardnye-stoly', 'kii'], true)) continue;
				$img = '';
				$q = wc_get_products(['category' => [$t->slug], 'limit' => 1, 'return' => 'ids', 'orderby' => 'date']);
				if ($q && ($iid = get_post_thumbnail_id($q[0]))) $img = wp_get_attachment_image($iid, 'woocommerce_thumbnail', false, ['alt' => esc_attr($t->name), 'loading' => 'lazy']);
				echo '<a class="bm-cat" href="' . esc_url(get_term_link($t)) . '">' . $img . '<b>' . esc_html($t->name) . '</b><span>' . bm_cat_total($t) . ' товаров</span></a>';
			}
			?>
		</div>
	</section>

	<section class="bm-sec">
		<div class="bm-sech"><h2>Бренды</h2></div>
		<div class="bm-brands"><?php foreach (get_terms(['taxonomy' => 'pa_brand', 'hide_empty' => false]) as $b) echo '<a href="' . esc_url(get_term_link($b)) . '">' . esc_html($b->name) . '</a>'; ?></div>
	</section>

	<section class="bm-sec">
		<div class="bm-sech"><h2>Гиды и статьи</h2><a href="<?php echo esc_url(home_url('/blog/')); ?>">Блог →</a></div>
		<div class="bm-hubs">
			<?php foreach (get_terms(['taxonomy' => 'category', 'hide_empty' => false, 'exclude' => [get_option('default_category')]]) as $h) echo '<a href="' . esc_url(get_term_link($h)) . '"><b>' . esc_html($h->name) . '</b><span>' . esc_html(wp_strip_all_tags($h->description)) . '</span></a>'; ?>
		</div>
	</section>
</div>
<?php get_footer();
