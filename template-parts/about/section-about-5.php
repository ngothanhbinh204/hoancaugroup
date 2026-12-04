<?php
/**
 * About Page Section 5: Hệ sinh thái (Video).
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_5', $post_id)) {
	return;
}

$sec_id = ltrim((string) get_field('about_5_section_id', $post_id), '#');
$video  = get_field('about_5_video', $post_id);
$poster = get_field('about_5_poster', $post_id);
$link   = get_field('about_5_link', $post_id);

if (empty($video['url']) && empty($poster)) {
	return;
}
?>
<section class="about-5"<?php echo $sec_id !== '' ? ' id="' . esc_attr($sec_id) . '"' : ''; ?>>
	<div class="wrap-video" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
		<?php if (!empty($link['url'])) : ?>
			<a class="img-ratio ratio:pt-[975_1920]" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
		<?php else : ?>
			<div class="img-ratio ratio:pt-[975_1920]">
		<?php endif; ?>
			<?php if (!empty($video['url'])) : ?>
				<video class="w-full h-full object-cover" src="<?php echo esc_url($video['url']); ?>" autoplay muted loop playsinline<?php echo !empty($poster['url']) ? ' poster="' . esc_url($poster['url']) . '"' : ''; ?>></video>
			<?php elseif (!empty($poster)) : ?>
				<?php echo get_image_attrachment($poster, 'image', array('class' => 'w-full h-full object-cover', 'alt' => '')); ?>
			<?php endif; ?>
		<?php if (!empty($link['url'])) : ?>
			</a>
		<?php else : ?>
			</div>
		<?php endif; ?>
	</div>
</section>
