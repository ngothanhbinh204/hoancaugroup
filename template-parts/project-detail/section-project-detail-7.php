<?php
/**
 * Project Detail Section 7: Tin tức liên quan.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_7')) {
	return;
}

$posts = get_field('project_detail_7_posts');
if (empty($posts) || !is_array($posts)) {
	return;
}
?>
<div class="project-detail-7 section-py bg-white">
	<div class="section-news-related">
		<div class="container-160">
			<h2 class="block-title text-center mb-base"><?php echo esc_html__('Tin tức liên quan', 'canhcamtheme'); ?></h2>
			<div class="swiper-column-auto relative auto-3-column large-gap autoplay">
				<div class="swiper">
					<div class="swiper-wrapper">
						<?php foreach ($posts as $p_item) :
							$pid = is_object($p_item) ? $p_item->ID : absint($p_item);
							if (!$pid) {
								continue;
							}
						?>
							<div class="swiper-slide">
								<?php get_template_part('template-parts/cards/card-news', null, array(
									'post_id'      => $pid,
									'variant'      => 'grid',
									'show_excerpt' => false,
								)); ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="wrap-button-slide">
					<div class="btn btn-sw-1 btn-prev"></div>
					<div class="btn btn-sw-1 btn-next"></div>
				</div>
			</div>
		</div>
	</div>
</div>
