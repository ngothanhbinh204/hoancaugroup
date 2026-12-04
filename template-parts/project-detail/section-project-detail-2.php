<?php
/**
 * Project Detail Section 2: Vị trí dự án.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_2')) {
	return;
}

$image = get_field('project_detail_2_image');
$title = get_field('project_detail_2_title');
$desc  = get_field('project_detail_2_desc');
$infos = get_field('project_detail_2_infos');

if (empty($image) && empty($title) && empty($desc) && empty($infos)) {
	return;
}
?>
<section class="project-detail-2 bg-[#01335A]">
	<div class="container-160">
		<div class="wrapper-main grid items-center lg:grid-cols-[31.56%_1fr] grid-cols-1">
			<?php if (!empty($image)) : ?>
				<div class="col-left" stick-to-edge="left" unstick-min="1200">
					<div class="map">
						<span class="img-ratio ratio:pt-[880_664]">
							<?php echo get_image_attrachment($image, 'image', array('alt' => $title)); ?>
						</span>
					</div>
				</div>
			<?php endif; ?>
			<div class="col-right">
				<div class="box-content flex flex-col gap-base rem:max-w-[784px] w-full ml-auto">
					<?php if (!empty($title)) : ?>
						<h2 class="block-title"><?php echo esc_html($title); ?></h2>
					<?php endif; ?>
					<?php if (!empty($desc)) : ?>
						<div class="ctn body-1 text-white"><?php echo wp_kses_post($desc); ?></div>
					<?php endif; ?>
					<?php if (!empty($infos) && is_array($infos)) : ?>
						<div class="infos flex flex-col gap-4">
							<?php foreach ($infos as $info) :
								$ititle = !empty($info['item_title']) ? $info['item_title'] : '';
								$ivalue = !empty($info['item_value']) ? $info['item_value'] : '';
							?>
								<div class="item border-b border-b-white/10 heading-5 font-semibold">
									<div class="title text-white"><?php echo esc_html($ititle); ?></div>
									<div class="value text-right text-Primary-1"><?php echo esc_html($ivalue); ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
