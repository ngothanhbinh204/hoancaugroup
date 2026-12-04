<?php
/**
 * Industries Detail Section 2: Dự án nổi bật (ACF Relationship).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_detail_2')) {
	return;
}

$title    = get_field('detail_2_title');
$projects = get_field('detail_2_projects');

if (empty($projects) || !is_array($projects)) {
	return;
}
?>
<section class="industries-detail-2 section-py">
	<div class="container-160">
		<?php if (!empty($title)) : ?>
			<h2 class="block-title text-center mb-base" data-aos="fade-up" data-aos-anchor-placement="center-bottom"><?php echo esc_html($title); ?></h2>
		<?php endif; ?>
		<div class="swiper-column-auto relative auto-3-column large-gap swiper-loop autoplay" data-aos="fade-up" data-aos-anchor-placement="center-bottom" data-aos-delay="200">
			<div class="swiper">
				<div class="swiper-wrapper">
					<?php foreach ($projects as $proj) :
						$pid = is_object($proj) ? $proj->ID : absint($proj);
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
