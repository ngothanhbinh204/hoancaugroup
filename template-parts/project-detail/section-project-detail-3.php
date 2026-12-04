<?php
/**
 * Project Detail Section 3: Sản phẩm.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_3')) {
	return;
}

$title = get_field('project_detail_3_title');
$tabs  = get_field('project_detail_3_tabs');

if (empty($tabs) || !is_array($tabs)) {
	return;
}
?>
<section class="project-detail-3 xl:pt-20 xl:rem:pb-[103px] py-10" data-toggle="tabslet">
	<div class="container-160">
		<div class="wrap-heading flex flex-col gap-6 text-center mb-6">
			<?php if (!empty($title)) : ?>
				<h2 class="block-title"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>
			<div class="nav-primary style-secondary">
				<ul>
					<?php foreach ($tabs as $idx => $tab) :
						$tab_title = !empty($tab['item_title']) ? $tab['item_title'] : '';
					?>
						<li<?php echo $idx === 0 ? ' class="active"' : ''; ?>>
							<a href="#product-tab<?php echo esc_attr($idx + 1); ?>"><?php echo esc_html($tab_title); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<?php foreach ($tabs as $idx => $tab) :
			$gallery = !empty($tab['item_gallery']) ? $tab['item_gallery'] : array();
		?>
			<div class="tabslet-content<?php echo $idx === 0 ? ' active' : ''; ?>" id="product-tab<?php echo esc_attr($idx + 1); ?>">
				<?php if (!empty($gallery) && is_array($gallery)) : ?>
					<div class="swiper-column-auto relative autoplay">
						<div class="swiper">
							<div class="swiper-wrapper">
								<?php foreach ($gallery as $img) :
									$caption = !empty($img['caption']) ? $img['caption'] : (!empty($img['title']) ? $img['title'] : '');
								?>
									<div class="swiper-slide">
										<div class="box-product grid lg:grid-cols-2 grid-cols-1 bg-white border border-Utility-gray-100">
											<div class="col-left">
												<div class="img">
													<span class="img-ratio ratio:pt-[747_800]">
														<?php echo get_image_attrachment($img, 'image', array('alt' => $caption)); ?>
													</span>
												</div>
											</div>
											<div class="col-right">
												<div class="img">
													<span class="img-ratio ratio:pt-[747_800]">
														<?php echo get_image_attrachment($img, 'image', array('alt' => $caption)); ?>
													</span>
												</div>
											</div>
										</div>
										<?php if ($caption !== '') : ?>
											<div class="content mt-5 text-center">
												<div class="title heading-8 font-semibold uppercase text-Primary-2 tracking-[1.2px]"><?php echo esc_html($caption); ?></div>
											</div>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="wrap-button-slide">
							<div class="btn btn-sw-1 btn-prev"></div>
							<div class="btn btn-sw-1 btn-next"></div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
