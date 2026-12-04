<?php
/**
 * Industries Detail Section 1: Giới thiệu & Lĩnh vực thành phần.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_detail_1')) {
	return;
}

$title    = get_field('detail_1_title');
$subtitle = get_field('detail_1_subtitle');
$gallery  = get_field('detail_1_gallery');
$desc     = get_field('detail_1_desc');
$items    = get_field('detail_1_items');

if (empty($title)) {
	$title = get_the_title();
}
if (empty($desc)) {
	$desc = get_the_content();
}

if (empty($title) && empty($subtitle) && empty($gallery) && empty($desc) && empty($items)) {
	return;
}
?>
<section class="industries-detail-1 relative bg-Secondary-bg">
	<div class="container-160 relative z-1">
		<div class="wrapper py-25">
			<div class="line" aria-hidden="true"></div>
			<div class="col-title" data-aos="fade-right" data-aos-anchor-placement="center-bottom" data-aos-delay="400">
				<?php if (!empty($title)) : ?>
					<div class="block-title xl:mb-8 mb-4"><?php echo wp_kses_post($title); ?></div>
				<?php endif; ?>
				<?php if (!empty($subtitle)) : ?>
					<h2 class="title heading-4 font-bold text-Primary-2"><?php echo esc_html($subtitle); ?></h2>
				<?php endif; ?>
			</div>

			<?php if (!empty($gallery) && is_array($gallery)) : ?>
				<div class="col-img" data-aos="zoom-in" data-aos-anchor-placement="center-bottom">
					<div class="swiper-column-auto relative autoplay swiper-rewind">
						<div class="swiper">
							<div class="swiper-wrapper">
								<?php foreach ($gallery as $img) : ?>
									<div class="swiper-slide">
										<div class="img img-ratio ratio:pt-[506_506]">
											<?php echo get_image_attrachment($img, 'image', array('alt' => get_the_title())); ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<?php if (!empty($desc)) : ?>
				<div class="col-desc" data-aos="fade-left" data-aos-anchor-placement="center-bottom" data-aos-delay="400">
					<div class="ctn body-1"><?php echo wp_kses_post($desc); ?></div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php if (!empty($items) && is_array($items)) : ?>
		<div class="industries-list relative bg-Primary-1 z-1 rem:mt-[55px] rem:py-[24px] border-b border-Primary-2/20">
			<?php foreach ($items as $item) :
				$item_gallery = !empty($item['item_gallery']) ? $item['item_gallery'] : array();
				$item_title   = !empty($item['item_title']) ? $item['item_title'] : '';
				$item_desc    = !empty($item['item_desc']) ? $item['item_desc'] : '';
				$item_link    = !empty($item['item_link']) ? $item['item_link'] : array();
			?>
				<div class="item">
					<div class="container-160">
						<div class="wrapper">
							<?php if (!empty($item_gallery) && is_array($item_gallery)) : ?>
								<div class="col-img" data-aos="fade-right" data-aos-anchor-placement="center-bottom">
									<div class="swiper-column-auto relative swiper-loop autoplay swiper-effect-fade pagination-dot">
										<div class="swiper">
											<div class="swiper-wrapper">
												<?php foreach ($item_gallery as $g_img) : ?>
													<div class="swiper-slide">
														<div class="item">
															<?php if (!empty($item_link['url'])) : ?>
																<a class="img img-ratio ratio:pt-[480_1056] zoom-img-medium block" href="<?php echo esc_url($item_link['url']); ?>"<?php echo !empty($item_link['target']) ? ' target="' . esc_attr($item_link['target']) . '" rel="noopener"' : ''; ?>>
																	<?php echo get_image_attrachment($g_img, 'image', array('alt' => $item_title)); ?>
																</a>
															<?php else : ?>
																<div class="img img-ratio ratio:pt-[480_1056] zoom-img-medium block">
																	<?php echo get_image_attrachment($g_img, 'image', array('alt' => $item_title)); ?>
																</div>
															<?php endif; ?>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
										<div class="wrap-pagination">
											<div class="swiper-pagination"></div>
										</div>
									</div>
								</div>
							<?php endif; ?>
							<div class="col-content" data-aos="fade-left" data-aos-anchor-placement="center-bottom">
								<div class="wrap-text flex flex-col gap-4">
									<?php if ($item_title !== '') : ?>
										<h3 class="title title-30 uppercase text-Primary-2 font-extrabold tracking-[-0.6px]"><?php echo esc_html($item_title); ?></h3>
									<?php endif; ?>
									<?php if ($item_desc !== '') : ?>
										<div class="ctn body-1"><?php echo wp_kses_post($item_desc); ?></div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
