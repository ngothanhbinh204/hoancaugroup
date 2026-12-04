<?php
/**
 * Recruitment List Section 3: Chính sách phúc lợi.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_recruitment_3')) {
	return;
}

$decor = get_field('recruitment_3_decor');
$title = get_field('recruitment_3_title');
$items = get_field('recruitment_3_items');

if (empty($title) && empty($items)) {
	return;
}
?>
<section class="recruitment-3 section-py">
	<?php if (!empty($decor)) : ?>
		<div class="decor">
			<?php echo get_image_attrachment($decor, 'image', array('alt' => '')); ?>
		</div>
	<?php endif; ?>
	<div class="container-160">
		<div class="wrapper-main grid lg:grid-cols-[calc(396/1600*100%)_1fr] grid-cols-1 xl:gap-0 gap-base">
			<?php if (!empty($title)) : ?>
				<div class="col-left">
					<h2 class="block-title"><?php echo wp_kses($title, array('br' => array())); ?></h2>
				</div>
			<?php endif; ?>
			<?php if (!empty($items) && is_array($items)) : ?>
				<div class="col-right xl:rem:pl-[9px]">
					<div class="wrapper grid grid-cols-3 gap-8">
						<?php foreach ($items as $item) :
							$icon_img  = !empty($item['item_icon']) ? $item['item_icon'] : '';
							$icon_name = !empty($item['item_icon_name']) ? $item['item_icon_name'] : 'apartment';
							$ititle    = !empty($item['item_title']) ? $item['item_title'] : '';
							$idesc     = !empty($item['item_content']) ? $item['item_content'] : '';
						?>
							<div class="box-policy flex flex-col rem:gap-[11px]">
								<div class="icon sq-16 text-Primary-1 flex-center">
									<?php if (!empty($icon_img)) : ?>
										<?php echo get_image_attrachment($icon_img, 'image', array('alt' => $ititle)); ?>
									<?php else : ?>
										<i class="material-symbols-outlined-200 rem:text-[64px]"><?php echo esc_html($icon_name); ?></i>
									<?php endif; ?>
								</div>
								<div class="content">
									<?php if ($ititle !== '') : ?>
										<h3 class="title heading-4 text-Primary-2 font-bold rem:mb-[11px]"><?php echo esc_html($ititle); ?></h3>
									<?php endif; ?>
									<?php if ($idesc !== '') : ?>
										<div class="ctn body-1"><?php echo wp_kses_post($idesc); ?></div>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
