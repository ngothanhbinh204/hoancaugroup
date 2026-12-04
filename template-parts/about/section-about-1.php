<?php
/**
 * About Page Section 1: Giới thiệu về công ty.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_1', $post_id)) {
	return;
}

$sec_id = ltrim((string) get_field('about_1_section_id', $post_id), '#');
$title  = (string) get_field('about_1_title', $post_id);
$desc   = (string) get_field('about_1_desc', $post_id);
$image  = get_field('about_1_image', $post_id);

if ($title === '' && empty_content($desc) && empty($image)) {
	return;
}
?>
<section class="about-1"<?php echo $sec_id !== '' ? ' id="' . esc_attr($sec_id) . '"' : ''; ?>>
	<div class="container-160">
		<div class="wrapper grid items-center lg:grid-cols-2 grid-cols-1">
			<div class="col-left xl:rem:pr-[118px]">
				<?php if ($title !== '') : ?>
					<h2 class="block-title mb-base" data-aos="fade-up" data-aos-anchor-placement="center-bottom"><?php echo esc_html($title); ?></h2>
				<?php endif; ?>
				<?php if (!empty_content($desc)) : ?>
					<div class="format-content body-1 text-justify font-light space-y-4 font-secondary pl-5 border-l border-l-Primary-1" data-aos="fade-up" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
						<?php echo wp_kses_post($desc); ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if (!empty($image)) : ?>
				<div class="col-right" stick-to-edge="right" unstick-min="1200">
					<div class="img" data-aos="fade-left" data-aos-delay="400" data-aos-anchor-placement="center-bottom">
						<span class="img-ratio">
							<?php echo get_image_attrachment($image, 'image', array('alt' => $title)); ?>
						</span>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
