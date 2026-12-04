<?php
/**
 * Home Section 3: Con số nổi bật & Bản đồ chi nhánh.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_home_3')) {
	return;
}

$stroke     = get_field('home_3_stroke');
$title      = get_field('home_3_title');
$desc       = get_field('home_3_desc');
$stats      = get_field('home_3_stats');
$map_bg     = get_field('home_3_map_bg');
$map_bg_mb  = get_field('home_3_map_bg_mobile');
$locations  = get_field('home_3_locations');
$map_labels = get_field('home_3_map_labels');

if (empty($title) && empty($stats) && empty($locations)) {
	return;
}
?>
<section class="home-3 home-item-animation xl:py-15 py-10 bg-[#FFF9EE]" id="home-3">
	<div class="container-160">
		<div class="wrapper-main grid items-center lg:grid-cols-[calc(753/1600*100%)_1fr] grid-cols-1 xl:gap-0 gap-base">
			<div class="col-left">
				<div class="wrap-heading">
					<div class="wrap-title">
						<?php if (!empty($stroke)) : ?>
							<span class="title-stroke" aria-hidden="true"><?php echo esc_html($stroke); ?></span>
						<?php endif; ?>
						<?php if (!empty($title)) : ?>
							<h2 class="block-title"><?php echo esc_html($title); ?></h2>
						<?php endif; ?>
					</div>
					<?php if (!empty($desc)) : ?>
						<div class="format-content body-1 md:rem:mt-[50px] mt-base"><?php echo wp_kses_post($desc); ?></div>
					<?php endif; ?>
				</div>

				<?php if (!empty($stats) && is_array($stats)) : ?>
					<div class="wrapper grid grid-cols-2 xl:rem:gap-[56px] gap-base xl:mt-12 mt-base">
						<?php foreach ($stats as $stat) :
							$num    = isset($stat['item_number']) ? $stat['item_number'] : '';
							$suffix = isset($stat['item_suffix']) ? $stat['item_suffix'] : '';
							$stitle = isset($stat['item_title']) ? $stat['item_title'] : '';
						?>
							<div class="item flex flex-col gap-3 pb-5 border-b border-Primary-1">
								<div class="number countup" data-number="<?php echo esc_attr($num); ?>">
									<span class="count-value"></span>
									<?php if ($suffix !== '') : ?>
										<span class="suffix"><?php echo esc_html($suffix); ?></span>
									<?php endif; ?>
								</div>
								<?php if ($stitle !== '') : ?>
									<div class="title body-1 font-bold text-Primary-2"><?php echo esc_html($stitle); ?></div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if (!empty($map_bg) || !empty($locations)) : ?>
				<div class="col-right xl:rem:pl-[134px]">
					<div class="wrap-image is-desktop img-ratio ratio:pt-[819_711] hidden lg:block">
						<?php
						if (!empty($map_bg)) {
							echo get_image_attrachment($map_bg, 'image', array('class' => 'map-bg', 'alt' => $title));
						}
						?>
						<div class="location-layer">
							<?php if (!empty($locations) && is_array($locations)) :
								foreach ($locations as $idx => $loc) :
									$num     = $idx + 1;
									$name    = !empty($loc['item_name']) ? $loc['item_name'] : '';
									$pc_left = isset($loc['item_pc_left']) ? $loc['item_pc_left'] : '0';
									$pc_top  = isset($loc['item_pc_top']) ? $loc['item_pc_top'] : '0';
							?>
									<button class="location-marker location-<?php echo esc_attr($num); ?>" type="button" style="left:<?php echo esc_attr($pc_left); ?>%;top:<?php echo esc_attr($pc_top); ?>%" aria-label="<?php echo esc_attr($name); ?>">
										<span class="location-halo is-inner" aria-hidden="true"></span>
										<span class="location-halo is-outer" aria-hidden="true"></span>
										<span class="location-dot" aria-hidden="true"></span>
									</button>
							<?php
								endforeach;
							endif;
							if (!empty($map_labels) && is_array($map_labels)) :
								foreach ($map_labels as $lbl) :
									$lname   = !empty($lbl['item_name']) ? $lbl['item_name'] : '';
									$pc_left = isset($lbl['item_pc_left']) ? $lbl['item_pc_left'] : '0';
									$pc_top  = isset($lbl['item_pc_top']) ? $lbl['item_pc_top'] : '0';
							?>
									<div class="map-label" style="left:<?php echo esc_attr($pc_left); ?>%;top:<?php echo esc_attr($pc_top); ?>%"><span><?php echo esc_html($lname); ?></span></div>
							<?php
								endforeach;
							endif;
							?>
						</div>
					</div>

					<div class="wrap-image is-mobile img-ratio ratio:pt-[531_390] lg:hidden">
						<?php
						$mb_img = !empty($map_bg_mb) ? $map_bg_mb : $map_bg;
						if (!empty($mb_img)) {
							echo get_image_attrachment($mb_img, 'image', array('class' => 'map-bg', 'alt' => $title));
						}
						?>
						<div class="location-layer">
							<?php if (!empty($locations) && is_array($locations)) :
								foreach ($locations as $idx => $loc) :
									$num     = $idx + 1;
									$name    = !empty($loc['item_name']) ? $loc['item_name'] : '';
									$mb_left = isset($loc['item_mb_left']) && $loc['item_mb_left'] !== '' ? $loc['item_mb_left'] : (isset($loc['item_pc_left']) ? $loc['item_pc_left'] : '0');
									$mb_top  = isset($loc['item_mb_top']) && $loc['item_mb_top'] !== '' ? $loc['item_mb_top'] : (isset($loc['item_pc_top']) ? $loc['item_pc_top'] : '0');
							?>
									<button class="location-marker location-<?php echo esc_attr($num); ?>" type="button" style="left:<?php echo esc_attr($mb_left); ?>%;top:<?php echo esc_attr($mb_top); ?>%" aria-label="<?php echo esc_attr($name); ?>">
										<span class="location-hit" aria-hidden="true"></span>
									</button>
							<?php
								endforeach;
							endif;
							?>
						</div>
					</div>

					<?php if (!empty($locations) && is_array($locations)) : ?>
						<div class="wrap-location-lists hidden">
							<?php foreach ($locations as $idx => $loc) :
								$num  = $idx + 1;
								$name = !empty($loc['item_name']) ? $loc['item_name'] : '';
								$addr = !empty($loc['item_address']) ? $loc['item_address'] : '';
							?>
								<div class="map-location location-<?php echo esc_attr($num); ?>">
									<?php if ($name !== '') : ?>
										<div class="name body-1 font-semibold"><?php echo esc_html($name); ?></div>
									<?php endif; ?>
									<?php if ($addr !== '') : ?>
										<div class="address flex items-start gap-1">
											<div class="icon rem:w-[25px] flex-center"><span class="material-symbols-outlined text-xl">location_on</span></div>
											<div class="text flex-1 body-3"><?php echo esc_html($addr); ?></div>
										</div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
