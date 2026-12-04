<?php
/**
 * Project Detail Section 1: Tổng quan dự án.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_1')) {
	return;
}

$title = get_field('project_detail_1_title');
$desc  = get_field('project_detail_1_desc');
$image = get_field('project_detail_1_image');
$infos = get_field('project_detail_1_infos');

if (empty($title) && empty($desc) && empty($image) && empty($infos)) {
	return;
}
?>
<section class="project-detail-1">
	<div class="container-160">
		<div class="wrapper grid grid-cols-2 xl:gap-0 gap-base">
			<div class="col-left xl:rem:py-[102px] xl:rem:pr-[48px]">
				<?php if (!empty($title)) : ?>
					<h2 class="block-title xl:rem:mb-[46px] mb-8"><?php echo esc_html($title); ?></h2>
				<?php endif; ?>
				<?php if (!empty($desc)) : ?>
					<div class="ctn body-1 mb-6"><?php echo wp_kses_post($desc); ?></div>
				<?php endif; ?>
				<?php if (!empty($infos) && is_array($infos)) : ?>
					<div class="infos flex flex-col">
						<?php foreach ($infos as $info) :
							$icon_img  = !empty($info['item_icon']) ? $info['item_icon'] : '';
							$icon_name = !empty($info['item_icon_name']) ? $info['item_icon_name'] : '';
							$ititle    = !empty($info['item_title']) ? $info['item_title'] : '';
							$ivalue    = !empty($info['item_value']) ? $info['item_value'] : '';
						?>
							<div class="item flex items-center gap-2 py-5 border-b border-b-Utility-gray-200 first:border-t first:border-t-Utility-gray-200">
								<div class="icon sq-16 flex-center flex-shrink-0 rem:text-[64px] text-Primary-1">
									<?php if (!empty($icon_img)) : ?>
										<?php echo get_image_attrachment($icon_img, 'image', array('alt' => $ititle)); ?>
									<?php elseif ($icon_name !== '') : ?>
										<i class="material-symbols-outlined-200"><?php echo esc_html($icon_name); ?></i>
									<?php endif; ?>
								</div>
								<div class="content flex flex-col gap-1 text-Primary-2">
									<?php if ($ititle !== '') : ?>
										<div class="title body-1"><?php echo esc_html($ititle); ?></div>
									<?php endif; ?>
									<?php if ($ivalue !== '') : ?>
										<div class="value heading-5 font-semibold"><?php echo esc_html($ivalue); ?></div>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if (!empty($image)) : ?>
				<div class="col-right" stick-to-edge="right" unstick-min="1200">
					<div class="img h-full">
						<span class="img-ratio h-full">
							<?php echo get_image_attrachment($image, 'image', array('alt' => get_the_title())); ?>
						</span>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
