<?php
/**
 * Industries List Section 1: Lĩnh vực hoạt động (WP_Query CPT industry).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_industries_1')) {
	return;
}

$title = get_field('industries_1_title');
$desc  = get_field('industries_1_desc');

$industries_query = new WP_Query(array(
	'post_type'              => 'industry',
	'post_status'            => 'publish',
	'posts_per_page'         => -1,
	'orderby'                => 'menu_order date',
	'order'                  => 'ASC',
	'no_found_rows'          => true,
	'ignore_sticky_posts'    => true,
	'update_post_meta_cache' => true,
	'update_post_term_cache' => false,
));

if (empty($title) && empty($desc) && !$industries_query->have_posts()) {
	return;
}
?>
<section class="industries-1 relative">
	<?php if (!empty($title) || !empty($desc)) : ?>
		<div class="container-160 relative z-1">
			<div class="wrap-heading rem:pt-[69px] flex -lg:flex-col lg:items-center justify-between gap-base">
				<?php if (!empty($title)) : ?>
					<div class="block-title" data-aos="fade-right" data-aos-anchor-placement="center-bottom"><?php echo wp_kses_post($title); ?></div>
				<?php endif; ?>
				<?php if (!empty($desc)) : ?>
					<div class="ctn body-1 lg:rem:w-[512px] max-w-full" data-aos="fade-left" data-aos-anchor-placement="center-bottom"><?php echo wp_kses_post($desc); ?></div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ($industries_query->have_posts()) : ?>
		<div class="industries-list relative bg-Secondary-bg z-1 rem:mt-[55px] border-b border-Primary-2/20">
			<?php
			while ($industries_query->have_posts()) :
				$industries_query->the_post();
				get_template_part('template-parts/cards/card-industry', null, array('post_id' => get_the_ID()));
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>
</section>
