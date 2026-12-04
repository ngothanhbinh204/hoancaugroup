<?php
/**
 * Sustainable Development Section 4: Trụ cột bền vững.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_sd_4')) {
	return;
}

$items = get_field('sd_4_items');
if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="sustainable-development-4 section-py">
	<div class="container-160">
		<div class="wrap-list">
			<?php foreach ($items as $idx => $item) :
				$num    = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
				$ititle = !empty($item['item_title']) ? $item['item_title'] : '';
				$idesc  = !empty($item['item_desc']) ? $item['item_desc'] : '';
				$img    = !empty($item['item_image']) ? $item['item_image'] : '';
			?>
				<div class="item border-b border-Utility-gray-200 xl:rem:min-h-[280px] flex xl:items-center relative">
					<div class="col-content xl:rem:w-[836px] w-full relative z-1">
						<div class="wrap-text flex flex-col xl:py-20">
							<div class="wrap-title flex items-start gap-2.5 w-full xl:pb-12 -xl:pb-0">
								<div class="number title-30 font-extrabold text-Primary-1 tracking-[-0.6px] leading-[1.3] w-12.5 shrink-0"><?php echo esc_html($num); ?></div>
								<?php if ($ititle !== '') : ?>
									<h3 class="title title-30 font-extrabold text-Utility-gray-950 tracking-[-0.6px] leading-[1.3]"><?php echo esc_html($ititle); ?></h3>
								<?php endif; ?>
							</div>
							<?php if ($idesc !== '') : ?>
								<div class="ctn">
									<div class="desc-inner body-1 text-Utility-gray-950"><?php echo wp_kses_post($idesc); ?></div>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<?php if (!empty($img)) : ?>
						<div class="col-img">
							<div class="img-inner">
								<span class="img-ratio ratio:pt-[405_608] block">
									<?php echo get_image_attrachment($img, 'image', array('alt' => $ititle)); ?>
								</span>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
