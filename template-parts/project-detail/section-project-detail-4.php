<?php
/**
 * Project Detail Section 4: Tiện ích (Tabs).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_4')) {
	return;
}

$tabs = get_field('project_detail_4_tabs');
if (empty($tabs) || !is_array($tabs)) {
	return;
}
?>
<section class="project-detail-4 section-py bg-Secondary-bg" data-toggle="tabslet">
	<div class="container-160">
		<div class="wrap-heading mb-base text-center">
			<div class="wrap-nav">
				<ul class="tabslet-tab">
					<?php foreach ($tabs as $idx => $tab) :
						$tab_title = !empty($tab['item_title']) ? $tab['item_title'] : '';
					?>
						<li<?php echo $idx === 0 ? ' class="active"' : ''; ?>>
							<a href="#amenities-tab<?php echo esc_attr($idx + 1); ?>"><?php echo esc_html($tab_title); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<?php foreach ($tabs as $idx => $tab) :
			$gallery   = !empty($tab['item_gallery']) ? $tab['item_gallery'] : array();
			$amenities = !empty($tab['item_amenities']) ? $tab['item_amenities'] : array();
			$chunks    = (!empty($amenities) && is_array($amenities)) ? array_chunk($amenities, max(1, (int) ceil(count($amenities) / 5))) : array();
		?>
			<div class="tabslet-content<?php echo $idx === 0 ? ' active' : ''; ?>" id="amenities-tab<?php echo esc_attr($idx + 1); ?>">
				<?php if (!empty($gallery) && is_array($gallery)) : ?>
					<div class="wrap-img">
						<div class="swiper-column-auto relative autoplay">
							<div class="swiper">
								<div class="swiper-wrapper">
									<?php foreach ($gallery as $img) : ?>
										<div class="swiper-slide">
											<div class="img">
												<span class="img-ratio ratio:pt-[653_1600]">
													<?php echo get_image_attrachment($img, 'image', array('alt' => get_the_title())); ?>
												</span>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<?php if (!empty($chunks)) : ?>
					<div class="wrap-content mt-base grid xl:grid-cols-5 lg:grid-cols-3 grid-cols-2 xl:rem:gap-[71px] gap-base">
						<?php foreach ($chunks as $col_items) : ?>
							<div class="column flex flex-col rem:gap-[10px]">
								<?php foreach ($col_items as $am) :
									$icon_name = !empty($am['item_icon_name']) ? $am['item_icon_name'] : 'check_circle';
									$am_title  = !empty($am['item_title']) ? $am['item_title'] : '';
								?>
									<div class="item flex items-center gap-3">
										<div class="icon rem:w-[30px] rem:h-[30px] flex-center flex-shrink-0 bg-Primary-1 rounded-full body-2 text-Primary-2">
											<i class="material-symbols-outlined text-xl"><?php echo esc_html($icon_name); ?></i>
										</div>
										<div class="title"><?php echo esc_html($am_title); ?></div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
