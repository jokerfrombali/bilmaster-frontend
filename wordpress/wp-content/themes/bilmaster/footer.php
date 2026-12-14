<?php
if (function_exists('blocksy_after_current_template')) blocksy_after_current_template();
do_action('blocksy:content:bottom');
?>
</main>
<?php do_action('blocksy:content:after'); ?>
<footer class="bm-footer"><div class="bm-wrap">
	<div class="bm-fcols">
		<div>
			<a class="bm-logo bm-logo--inv" href="<?php echo esc_url(home_url('/')); ?>"><i>BM</i><span>BilMaster</span></a>
			<a class="bm-fphone" href="<?php echo esc_attr(bm_tel()); ?>"><?php echo esc_html(bm_phone()); ?></a>
			<p>Ежедневно 9:00–21:00<br>Москва и МО, доставка по всей России</p>
		</div>
		<div><h3>Бильярдные столы</h3>
			<a href="<?php echo esc_url(bm_cat_url('bilyardnye-stoly')); ?>">Все столы</a>
			<?php foreach (get_terms(['taxonomy' => 'product_cat', 'parent' => get_term_by('slug', 'bilyardnye-stoly', 'product_cat')->term_id ?? 0, 'hide_empty' => false]) as $t) echo '<a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a>'; ?>
		</div>
		<div><h3>Услуги</h3>
			<?php foreach (bm_services() as $s) echo '<a href="' . esc_url(get_permalink($s)) . '">' . esc_html(get_post_meta($s->ID, 'bm_short', true) ?: get_the_title($s)) . '</a>'; ?>
			<a href="<?php echo esc_url(bm_page_url('opt-i-kluby')); ?>">Опт и клубы</a>
		</div>
		<div><h3>Покупателям</h3>
			<a href="<?php echo esc_url(bm_cat_url('kii')); ?>">Кии</a>
			<a href="<?php echo esc_url(home_url('/catalog/')); ?>">Весь каталог</a>
			<a href="<?php echo esc_url(bm_page_url('dostavka-i-oplata')); ?>">Доставка и оплата</a>
			<a href="<?php echo esc_url(bm_page_url('garantiya')); ?>">Гарантия</a>
			<a href="<?php echo esc_url(bm_page_url('faq')); ?>">Вопросы и ответы</a>
			<a href="<?php echo esc_url(home_url('/blog/')); ?>">Блог</a>
			<a href="<?php echo esc_url(bm_page_url('kontakty')); ?>">Контакты</a>
		</div>
	</div>
	<div class="bm-copy">© <?php echo esc_html(date('Y')); ?> BilMaster — бильярдные столы, перетяжка и сборка в Москве.</div>
</div></footer>
<nav class="bm-mbar" aria-label="Быстрые действия">
	<a href="<?php echo esc_url(bm_cat_url('bilyardnye-stoly')); ?>"><?php echo bm_icon('table'); ?><span>Столы</span></a>
	<a href="<?php echo esc_url(bm_page_url('uslugi/peretyazhka-sukna')); ?>"><?php echo bm_icon('cloth'); ?><span>Перетяжка</span></a>
	<a href="<?php echo esc_attr(bm_tel()); ?>" class="is-call"><?php echo bm_icon('phone'); ?><span>Позвонить</span></a>
	<a href="<?php echo esc_url(bm_cat_url('kii')); ?>"><?php echo bm_icon('cue'); ?><span>Кии</span></a>
	<a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php echo bm_icon('cart'); ?><span>Корзина</span></a>
</nav>
</div>
<?php wp_footer(); ?>
</body>
</html>
