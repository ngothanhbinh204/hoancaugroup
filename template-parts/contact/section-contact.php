<?php
/**
 * Contact Page Section: Form liên hệ.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_contact', $post_id)) {
	return;
}

$decor_image    = get_field('contact_decor_image', $post_id);
$title          = (string) get_field('contact_title', $post_id);
$subtitle       = (string) get_field('contact_subtitle', $post_id);
$form_shortcode = (string) get_field('contact_form_shortcode', $post_id);

if (empty($decor_image) && $title === '' && empty_content($subtitle) && $form_shortcode === '') {
	return;
}
?>
<section class="contact bg-Primary-1">
	<?php if (!empty($decor_image)) : ?>
		<div class="decor">
			<?php echo get_image_attrachment($decor_image, 'image', array('alt' => $title)); ?>
		</div>
	<?php endif; ?>
	<div class="wrapper xl:pt-25 pt-10 xl:rem:pb-[173px] relative z-2">
		<div class="container">
			<div class="box-content rem:max-w-[1056px] w-full mx-auto">
				<?php if ($title !== '' || !empty_content($subtitle)) : ?>
					<div class="wrap-heading text-center mb-5 flex flex-col gap-5">
						<?php if ($title !== '') : ?>
							<h2 class="block-title !text-Primary-2"><?php echo esc_html($title); ?></h2>
						<?php endif; ?>
						<?php if (!empty_content($subtitle)) : ?>
							<div class="sub-title body-1 font-bold"><?php echo wp_kses_post($subtitle); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php
				if ($form_shortcode !== '') {
					echo canhcam_render_cf7_shortcode($form_shortcode, '');
				}
				?>
			</div>
		</div>
	</div>
</section>
