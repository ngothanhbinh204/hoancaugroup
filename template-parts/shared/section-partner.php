<?php
/**
 * Shared Section: Đối tác của chúng tôi (section-partner).
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'wrapper_class' => 'home-6',
		'wrapper_id'    => 'home-6',
		'stroke'        => canhcam_get_option('opt_partner_stroke', 'partners'),
		'title'         => canhcam_get_option('opt_partner_title', __('đối tác của chúng tôi', 'canhcamtheme')),
		'items'         => canhcam_get_option('opt_partner_items', array()),
	)
);

if (empty($args['items']) || !is_array($args['items'])) {
	return;
}
?>
<section class="<?php echo esc_attr($args['wrapper_class']); ?>"<?php echo !empty($args['wrapper_id']) ? ' id="' . esc_attr($args['wrapper_id']) . '"' : ''; ?>>
	<section class="section-partner xl:rem:pt-[120px] xl:pb-20 py-10 bg-[#FFF9EE] relative overflow-hidden">
		<div class="container-160 relative z-1">
			<div class="wrap-heading flex-center text-center mb-base">
				<div class="wrap-title">
					<?php if (!empty($args['stroke'])) : ?>
						<span class="title-stroke" aria-hidden="true"><?php echo esc_html($args['stroke']); ?></span>
					<?php endif; ?>
					<?php if (!empty($args['title'])) : ?>
						<h2 class="block-title"><?php echo esc_html($args['title']); ?></h2>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="big-wrapper overflow-hidden">
			<div class="relative">
				<div class="ratio-wrapper lg:img-ratio lg:ratio:pt-[160_1400]">
					<div class="ratio-inner lg:absolute inset-0 w-full h-full">
						<div class="wrapper lg:overflow-hidden h-full flex items-center">
							<div class="swiper">
								<div class="swiper-wrapper">
									<?php foreach ($args['items'] as $item) :
										$img      = !empty($item['item_image']) ? $item['item_image'] : '';
										$content  = !empty($item['item_content']) ? $item['item_content'] : '';
										$phone    = !empty($item['item_phone']) ? $item['item_phone'] : '';
										$map_link = !empty($item['item_map_link']) ? $item['item_map_link'] : array();
										$email    = !empty($item['item_email']) ? $item['item_email'] : '';
										$website  = !empty($item['item_website']) ? $item['item_website'] : array();
									?>
										<div class="swiper-slide">
											<?php if (!empty($img)) : ?>
												<div class="img px-6">
													<span class="img-ratio">
														<?php echo get_image_attrachment($img, 'image', array('alt' => '')); ?>
													</span>
												</div>
											<?php endif; ?>
											<div class="content">
												<?php if (!empty($content)) : ?>
													<div class="ctn"><?php echo wp_kses_post($content); ?></div>
												<?php endif; ?>
												<div class="line"></div>
												<div class="contacts">
													<div class="col">
														<?php if (!empty($phone)) : ?>
															<a class="item" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
																<div class="icon"><span class="material-symbols-outlined">phone</span></div>
																<span><?php echo esc_html($phone); ?></span>
															</a>
														<?php endif; ?>
														<?php if (!empty($map_link['url'])) : ?>
															<a class="item" href="<?php echo esc_url($map_link['url']); ?>" target="<?php echo esc_attr(!empty($map_link['target']) ? $map_link['target'] : '_blank'); ?>" rel="noopener">
																<div class="icon"><span class="material-symbols-outlined">location_on</span></div>
																<span><?php echo esc_html(!empty($map_link['title']) ? $map_link['title'] : __('Xem bản đồ', 'canhcamtheme')); ?></span>
															</a>
														<?php endif; ?>
													</div>
													<div class="col">
														<?php if (!empty($email)) : ?>
															<a class="item" href="mailto:<?php echo esc_attr($email); ?>">
																<div class="icon"><span class="material-symbols-outlined">mail</span></div>
																<span><?php echo esc_html($email); ?></span>
															</a>
														<?php endif; ?>
														<?php if (!empty($website['url'])) : ?>
															<a class="item" href="<?php echo esc_url($website['url']); ?>" target="<?php echo esc_attr(!empty($website['target']) ? $website['target'] : '_blank'); ?>" rel="noopener">
																<div class="icon"><span class="material-symbols-outlined">language</span></div>
																<span><?php echo esc_html(!empty($website['title']) ? $website['title'] : preg_replace('#^https?://#', '', $website['url'])); ?></span>
															</a>
														<?php endif; ?>
													</div>
												</div>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</section>
