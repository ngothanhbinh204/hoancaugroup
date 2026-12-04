<?php
/**
 * About Page Section 6: Giải thưởng.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_6', $post_id)) {
	return;
}

$sec_id   = ltrim((string) get_field('about_6_section_id', $post_id), '#');
$bg_image = get_field('about_6_bg_image', $post_id);
$bg_url   = !empty($bg_image) ? get_image_attrachment($bg_image, 'url') : '';
$subtitle = (string) get_field('about_6_subtitle', $post_id);
$title    = (string) get_field('about_6_title', $post_id);
$desc     = (string) get_field('about_6_desc', $post_id);
$items    = get_field('about_6_items', $post_id);

if ($subtitle === '' && $title === '' && empty_content($desc) && empty($items)) {
	return;
}
?>
<section class="about-6 xl:pt-25 xl:pb-[78px] py-10"<?php echo $sec_id !== '' ? ' id="' . esc_attr($sec_id) . '"' : ''; ?><?php echo !empty($bg_url) ? ' setBackground="' . esc_url($bg_url) . '"' : ''; ?>>
	<div class="container-160">
		<div class="wrapper-main grid items-center lg:grid-cols-[calc(512/1600*100%)_1fr] grid-cols-1 xl:gap-0 gap-base relative z-2">
			<div class="col-left" data-aos="fade-right" data-aos-anchor-placement="center-bottom">
				<?php if ($subtitle !== '') : ?>
					<div class="title-small"><?php echo esc_html($subtitle); ?></div>
				<?php endif; ?>
				<?php if ($title !== '') : ?>
					<h2 class="block-title !text-Primary-2 mt-5"><?php echo wp_kses($title, array('span' => array('class' => array()), 'br' => array())); ?></h2>
				<?php endif; ?>
				<?php if (!empty_content($desc)) : ?>
					<div class="ctn mt-base body-1"><?php echo wp_kses_post($desc); ?></div>
				<?php endif; ?>
			</div>
			<?php if (!empty($items) && is_array($items)) : ?>
				<div class="col-right xl:rem:pl-[61px]" data-aos="fade-left" data-aos-anchor-placement="center-bottom">
					<div class="swiper-column-auto relative swiper-loop autoplay">
						<div class="swiper">
							<div class="swiper-wrapper">
								<?php foreach ($items as $item) :
									$img     = !empty($item['item_image']) ? $item['item_image'] : '';
									$cup_img = !empty($item['item_cup_image']) ? $item['item_cup_image'] : '';
									$it_ttl  = !empty($item['item_title']) ? (string) $item['item_title'] : '';
									$link    = !empty($item['item_link']) ? $item['item_link'] : array();
								?>
									<div class="swiper-slide">
										<div class="box-award grid lg:grid-cols-[calc(690/902*100%)_1fr] grid-cols-1 bg-white rounded-5 xl:gap-0 gap-base overflow-hidden xl:rem:pt-[31px] xl:pl-10 xl:rem:pb-[47px] xl:rem:pr-[82px]">
											<div class="infos">
												<?php if (!empty($img)) : ?>
													<div class="img">
														<?php if (!empty($link['url'])) : ?>
															<a class="img-ratio ratio:pt-[403_690] rounded-5" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
																<?php echo get_image_attrachment($img, 'image', array('alt' => $it_ttl)); ?>
															</a>
														<?php else : ?>
															<div class="img-ratio ratio:pt-[403_690] rounded-5">
																<?php echo get_image_attrachment($img, 'image', array('alt' => $it_ttl)); ?>
															</div>
														<?php endif; ?>
													</div>
												<?php endif; ?>
												<?php if ($it_ttl !== '') : ?>
													<div class="content mt-5">
														<h3 class="title heading-4 text-Primary-2 font-bold"><?php echo esc_html($it_ttl); ?></h3>
													</div>
												<?php endif; ?>
											</div>
											<?php if (!empty($cup_img)) : ?>
												<div class="img-award xl:rem:pl-[84px]">
													<?php if (!empty($link['url'])) : ?>
														<a class="img-ratio ratio:pt-[421_128] img-contain" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
															<?php echo get_image_attrachment($cup_img, 'image', array('alt' => $it_ttl)); ?>
														</a>
													<?php else : ?>
														<div class="img-ratio ratio:pt-[421_128] img-contain">
															<?php echo get_image_attrachment($cup_img, 'image', array('alt' => $it_ttl)); ?>
														</div>
													<?php endif; ?>
												</div>
											<?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="arrow-btn mt-base flex-center gap-5 mt-3">
							<div class="btn btn-sw-1 btn-prev"></div>
							<div class="btn btn-sw-1 btn-next"></div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
