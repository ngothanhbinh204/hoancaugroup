<?php
/**
 * Sustainable Development Section 3: Mục tiêu giá trị bền vững.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_sd_3')) {
	return;
}

$image   = get_field('sd_3_image');
$title   = get_field('sd_3_title');
$content = get_field('sd_3_content');

if (empty($image) && empty($title) && empty($content)) {
	return;
}
?>
<section class="sustainable-development-3">
	<div class="wrap-bg relative rem:h-[960px] flex flex-col justify-end">
		<?php if (!empty($image)) : ?>
			<div class="bg-image">
				<span><?php echo get_image_attrachment($image, 'image', array('alt' => wp_strip_all_tags((string) $title))); ?></span>
			</div>
		<?php endif; ?>
		<div class="wrap-content relative z-2 rem:pb-[50px]">
			<div class="container-160">
				<div class="wrapper-main grid lg:grid-cols-[calc(720/1600*100%)_1fr] grid-cols-1 lg:gap-0 gap-base">
					<?php if (!empty($title)) : ?>
						<div class="col-left" data-aos="fade-right" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
							<div class="block-title"><?php echo wp_kses_post($title); ?></div>
						</div>
					<?php endif; ?>
					<?php if (!empty($content)) : ?>
						<div class="col-right" data-aos="fade-left" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
							<div class="format-content body-1 font-medium text-white"><?php echo wp_kses_post($content); ?></div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
