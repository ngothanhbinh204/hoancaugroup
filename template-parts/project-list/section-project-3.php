<?php
/**
 * Project List Section 3: Tin tức nổi bật (ACF Relationship post).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_3')) {
	return;
}

$title = get_field('project_3_title');
$posts = get_field('project_3_posts');

if (empty($posts) || !is_array($posts)) {
	return;
}
?>
<section class="project-3 xl:rem:py-[120px] py-10">
	<div class="container-160">
		<?php if (!empty($title)) : ?>
			<h2 class="block-title text-center mb-base"><?php echo esc_html($title); ?></h2>
		<?php endif; ?>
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
</section>
