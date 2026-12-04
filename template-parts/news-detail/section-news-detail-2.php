<?php
/**
 * News Detail Section 2: Tin tức liên quan.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
$cats    = wp_get_post_categories($post_id);

$query_args = array(
	'post_type'              => 'post',
	'post_status'            => 'publish',
	'posts_per_page'         => 6,
	'post__not_in'           => array($post_id),
	'orderby'                => 'date',
	'order'                  => 'DESC',
	'no_found_rows'          => true,
	'ignore_sticky_posts'    => true,
	'update_post_meta_cache' => true,
	'update_post_term_cache' => false,
);
if (!empty($cats)) {
	$query_args['category__in'] = $cats;
}

$related_query = new WP_Query($query_args);
if (!$related_query->have_posts()) {
	return;
}
?>
<section class="news-detail-2 section-py bg-Secondary-bg">
	<div class="section-news-related">
		<div class="container-160">
			<h2 class="block-title text-center mb-base"><?php echo esc_html__('Tin tức liên quan', 'canhcamtheme'); ?></h2>
			<div class="swiper-column-auto relative auto-3-column large-gap autoplay">
				<div class="swiper">
					<div class="swiper-wrapper">
						<?php
						while ($related_query->have_posts()) :
							$related_query->the_post();
						?>
							<div class="swiper-slide">
								<?php get_template_part('template-parts/cards/card-news', null, array(
									'post_id'      => get_the_ID(),
									'variant'      => 'grid',
									'show_excerpt' => false,
								)); ?>
							</div>
						<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
				<div class="wrap-button-slide">
					<div class="btn btn-sw-1 btn-prev"></div>
					<div class="btn btn-sw-1 btn-next"></div>
				</div>
			</div>
		</div>
	</div>
</section>
