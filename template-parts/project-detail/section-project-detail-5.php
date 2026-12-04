<?php
/**
 * Project Detail Section 5: Đội ngũ phát triển.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_5')) {
	return;
}

$title = get_field('project_detail_5_title');
$items = get_field('project_detail_5_items');

if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="project-detail-5 xl:rem:py-[120px] py-10">
	<?php if (!empty($title)) : ?>
		<div class="container-160">
			<h2 class="block-title text-center mb-base"><?php echo esc_html($title); ?></h2>
		</div>
	<?php endif; ?>
	<div class="swiper-column-auto relative autoplay" data-time="0" data-speed="5000">
		<div class="swiper">
			<div class="swiper-wrapper">
				<?php foreach ($items as $item) :
					$ititle = !empty($item['item_title']) ? $item['item_title'] : '';
					$img    = !empty($item['item_image']) ? $item['item_image'] : '';
				?>
					<div class="swiper-slide">
						<div class="box-partner text-center">
							<?php if ($ititle !== '') : ?>
								<div class="title heading-8 font-bold uppercase tracking-[1.2px] text-Primary-2 mb-5"><?php echo esc_html($ititle); ?></div>
							<?php endif; ?>
							<?php if (!empty($img)) : ?>
								<div class="img-partner">
									<span class="img-ratio ratio:pt-[105_242]">
										<?php echo get_image_attrachment($img, 'image', array('alt' => $ititle)); ?>
									</span>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
