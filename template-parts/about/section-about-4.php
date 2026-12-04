<?php
/**
 * About Page Section 4: Lịch sử hình thành.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_4', $post_id)) {
	return;
}

$sec_id = ltrim((string) get_field('about_4_section_id', $post_id), '#');
$title  = (string) get_field('about_4_title', $post_id);
$items  = get_field('about_4_items', $post_id);

if ($title === '' && empty($items)) {
	return;
}
?>
<section class="about-4 section-py"<?php echo $sec_id !== '' ? ' id="' . esc_attr($sec_id) . '"' : ''; ?>>
	<div class="container-160">
		<?php if ($title !== '') : ?>
			<h2 class="block-title mb-base text-center" data-aos="fade-up" data-aos-anchor-placement="center-bottom"><?php echo wp_kses($title, array('br' => array())); ?></h2>
		<?php endif; ?>
		<?php if (!empty($items) && is_array($items)) : ?>
			<div class="wrap-history" data-aos="fade-up" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
				<div class="history-main">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php foreach ($items as $item) :
								$img     = !empty($item['item_image']) ? $item['item_image'] : '';
								$caption = !empty($item['item_title']) ? (string) $item['item_title'] : '';
								$desc    = !empty($item['item_desc']) ? (string) $item['item_desc'] : '';
							?>
								<div class="swiper-slide">
									<?php if (!empty($img)) : ?>
										<div class="img">
											<div class="img-ratio ratio:pt-[400_600]">
												<?php echo get_image_attrachment($img, 'image', array('alt' => $caption)); ?>
											</div>
										</div>
									<?php endif; ?>
									<div class="content">
										<?php if ($caption !== '') : ?>
											<div class="caption"><?php echo esc_html($caption); ?></div>
										<?php endif; ?>
										<?php if (!empty_content($desc)) : ?>
											<div class="ctn"><?php echo wp_kses_post($desc); ?></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
				<div class="history-thumbs">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php foreach ($items as $item) :
								$year = !empty($item['item_year']) ? (string) $item['item_year'] : '';
							?>
								<div class="swiper-slide">
									<button class="year" type="button"><?php echo esc_html($year); ?></button>
									<div class="line"></div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
