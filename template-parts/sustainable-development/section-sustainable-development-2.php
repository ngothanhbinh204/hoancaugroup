<?php
/**
 * Sustainable Development Section 2: Thông điệp.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_sd_2')) {
	return;
}

$title   = get_field('sd_2_title');
$content = get_field('sd_2_content');
$image   = get_field('sd_2_image');

if (empty($title) && empty($content) && empty($image)) {
	return;
}
?>
<section class="sustainable-development-2 bg-Secondary-bg overflow-hidden">
	<div class="wrap-container">
		<div class="wrapper grid items-center lg:grid-cols-2 grid-cols-1">
			<div class="box-content border-b-6 border-b-Primary-1 h-full flex flex-col justify-center">
				<div class="col-left xl:rem:pl-[160px] xl:pr-20" data-aos="fade-right" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
					<?php if (!empty($title)) : ?>
						<div class="block-title mb-8"><?php echo wp_kses_post($title); ?></div>
					<?php endif; ?>
					<?php if (!empty($content)) : ?>
						<div class="format-content body-1"><?php echo wp_kses_post($content); ?></div>
					<?php endif; ?>
				</div>
			</div>
			<?php if (!empty($image)) : ?>
				<div class="col-right" stick-to-edge="right" unstick-min="1200">
					<div class="img" data-aos="fade-left" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
						<span class="img-ratio">
							<?php echo get_image_attrachment($image, 'image', array('alt' => wp_strip_all_tags((string) $title))); ?>
						</span>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
