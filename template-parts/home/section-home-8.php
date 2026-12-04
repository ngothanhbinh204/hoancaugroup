<?php
/**
 * Home Section 8: Phát triển bền vững (.wrap-main + .wrap-mobile).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_home_8')) {
	return;
}

$bg      = get_field('home_8_bg');
$bg_mb   = get_field('home_8_bg_mobile');
$title   = get_field('home_8_title');
$desc    = get_field('home_8_desc');
$link    = get_field('home_8_link');
$mb_img  = !empty($bg_mb) ? $bg_mb : $bg;

if (empty($title) && empty($desc) && empty($bg)) {
	return;
}
?>
<section class="home-8 overflow-x-hidden" id="home-8">
	<div class="wrap-main relative w-full overflow-hidden">
		<?php if (!empty($bg)) : ?>
			<div class="img bg" aria-hidden="true">
				<span><?php echo get_image_attrachment($bg, 'image', array('alt' => $title)); ?></span>
			</div>
		<?php endif; ?>
		<div class="ellipse" aria-hidden="true"></div>
		<div class="wrap-content">
			<div class="wrap-text">
				<?php if (!empty($title)) : ?>
					<h2 class="title" data-aos="fade-up"><?php echo wp_kses($title, array('br' => array())); ?></h2>
				<?php endif; ?>
				<?php if (!empty($desc)) : ?>
					<div class="text" data-aos="fade-up" data-aos-delay="200"><?php echo wp_kses_post($desc); ?></div>
				<?php endif; ?>
			</div>
			<?php if (!empty($link['url'])) : ?>
				<div class="wrap-btn" data-aos="fade-up" data-aos-delay="400">
					<a class="btn btn-primary style-default" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
						<span><?php echo esc_html(!empty($link['title']) ? $link['title'] : __('Tìm hiểu thêm', 'canhcamtheme')); ?></span>
						<div class="icon"></div>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="wrap-mobile hidden">
		<?php if (!empty($mb_img)) : ?>
			<div class="img bg" aria-hidden="true">
				<span><?php echo get_image_attrachment($mb_img, 'image', array('alt' => $title)); ?></span>
			</div>
		<?php endif; ?>
		<div class="wrap-content relative z-1 flex flex-col items-center text-center w-full">
			<?php if (!empty($title)) : ?>
				<h2 class="title block-title text-Primary-1"><?php echo wp_kses($title, array('br' => array())); ?></h2>
			<?php endif; ?>
			<?php if (!empty($desc)) : ?>
				<div class="text text-Utility-gray-950"><?php echo wp_kses_post($desc); ?></div>
			<?php endif; ?>
			<?php if (!empty($link['url'])) : ?>
				<div class="wrap-btn">
					<a class="btn btn-primary style-default" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
						<span><?php echo esc_html(!empty($link['title']) ? $link['title'] : __('Tìm hiểu thêm', 'canhcamtheme')); ?></span>
						<div class="icon"></div>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
