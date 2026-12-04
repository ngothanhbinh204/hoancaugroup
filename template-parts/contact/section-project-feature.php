<?php
/**
 * Contact Page Section: Dự án nổi bật.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_project_feature', $post_id)) {
	return;
}

$title       = (string) get_field('project_feature_title', $post_id);
$project_ids = get_field('project_feature_items', $post_id);

if (empty($project_ids) || !is_array($project_ids)) {
	return;
}
?>
<section class="project-feature section-py">
	<div class="container-160">
		<?php if ($title !== '') : ?>
			<h2 class="block-title text-center mb-base"><?php echo esc_html($title); ?></h2>
		<?php endif; ?>
		<div class="swiper-column-auto relative auto-3-column large-gap swiper-loop autoplay">
			<div class="swiper">
				<div class="swiper-wrapper">
					<?php foreach ($project_ids as $pid) :
						$pid = is_object($pid) ? $pid->ID : absint($pid);
						if (!$pid) {
							continue;
						}
					?>
						<div class="swiper-slide">
							<?php get_template_part('template-parts/cards/card-project', null, array('post_id' => $pid)); ?>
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
