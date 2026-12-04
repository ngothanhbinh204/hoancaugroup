<?php
/**
 * About Page Section: Menu Spy (section-scrollTo-active).
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_menu_spy', $post_id)) {
	return;
}

$items = get_field('about_menu_spy', $post_id);
if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="section-scrollTo-active" id="menu-spy">
	<div class="container">
		<ul>
			<?php foreach ($items as $item) :
				$label  = !empty($item['item_title']) ? (string) $item['item_title'] : '';
				$sec_id = !empty($item['item_id']) ? ltrim((string) $item['item_id'], '#') : '';
				if ($label === '' || $sec_id === '') {
					continue;
				}
			?>
				<li><a href="#<?php echo esc_attr($sec_id); ?>"><?php echo esc_html($label); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
