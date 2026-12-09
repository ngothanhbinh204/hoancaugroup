<?php
/**
 * Project List Section 1: Bộ sưu tập dự án (ACF Relationship CPT project).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_1')) {
	return;
}

$title = get_field('project_1_title');
$items = get_field('project_1_items');

if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="project-1 relative xl:pt-20 pt-10 z-10" id="project-collection">
	<?php if (!empty($title)) : ?>
		<div class="container-160">
			<div class="block-title text-center mb-base"><?php echo wp_kses_post($title); ?></div>
		</div>
	<?php endif; ?>
	<div class="lists-collection">
		<?php foreach ($items as $idx => $proj_item) :
			$pid        = is_object($proj_item) ? $proj_item->ID : absint($proj_item);
			if (!$pid) {
				continue;
			}
			$col_num    = ($idx % 3) + 1;
			$ptitle     = get_the_title($pid);
			$permalink  = get_permalink($pid);
			$excerpt    = get_the_excerpt($pid);
			$decor      = get_field('project_collection_decor', $pid);
			$infos      = get_field('project_collection_infos', $pid);
		?>
			<div class="wrap-project-collection collection-<?php echo esc_attr($col_num); ?> section-py">
				<div class="container-160">
					<?php if (!empty($decor)) :
						$decor_id    = is_array($decor) && !empty($decor['ID']) ? absint($decor['ID']) : (is_numeric($decor) ? absint($decor) : 0);
						$decor_url   = get_image_attrachment($decor, 'url');
						$is_svg      = $decor_url && preg_match('/\.svg(\?.*)?$/i', $decor_url);
						$decor_class = ($col_num > 1 && $is_svg) ? 'img-svg' : '';
					?>
						<div class="decor">
							<?php if ($decor_id) : ?>
								<?php echo wp_get_attachment_image($decor_id, 'full', false, array('class' => $decor_class, 'alt' => '')); ?>
							<?php elseif ($decor_url) : ?>
								<img<?php echo $decor_class !== '' ? ' class="' . esc_attr($decor_class) . '"' : ''; ?> src="<?php echo esc_url($decor_url); ?>" alt="" />
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="wrapper grid items-center xl:grid-cols-[466fr_712fr_336fr] grid-cols-1 rem:gap-[46px]">
						<div class="content flex flex-col xl:gap-8 gap-4">
							<h2 class="title title-36 font-bold text-Primary-1 tracking-[-0.72px] uppercase transition-all duration-300"><?php echo esc_html($ptitle); ?></h2>
							<?php if (!empty($excerpt)) : ?>
								<div class="ctn heading-5 font-semibold transition-all duration-300">
									<div><?php echo wp_kses_post($excerpt); ?></div>
								</div>
							<?php endif; ?>
							<div class="button">
								<a class="btn btn-primary" href="<?php echo esc_url($permalink); ?>">
									<span><?php echo esc_html__('Tìm hiểu thêm', 'canhcamtheme'); ?></span>
									<div class="icon"></div>
								</a>
							</div>
						</div>
						<div class="img">
							<a class="img-ratio ratio:pt-[475_712]" href="<?php echo esc_url($permalink); ?>">
								<?php echo get_image_post($pid, 'image', array('alt' => $ptitle)); ?>
							</a>
						</div>
						<?php if (!empty($infos) && is_array($infos)) : ?>
							<div class="infos flex flex-col gap-4">
								<?php foreach ($infos as $info) :
									$icon_name = !empty($info['item_icon_name']) ? $info['item_icon_name'] : 'location_on';
									$val       = !empty($info['item_value']) ? $info['item_value'] : '';
									if ($val === '') {
										continue;
									}
								?>
									<div class="item flex items-center gap-2 text-[#666] transition-all duration-300">
										<div class="icon sq-5 flex-center flex-shrink-0">
											<i class="material-symbols-outlined-500 text-xl"><?php echo esc_html($icon_name); ?></i>
										</div>
										<div class="value heading-6 font-semibold"><?php echo esc_html($val); ?></div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
