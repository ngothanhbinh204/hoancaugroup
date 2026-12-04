<?php
/**
 * Home Section 2: Giới thiệu & Giá trị cốt lõi.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_home_2')) {
	return;
}

$stroke = get_field('home_2_stroke');
$title  = get_field('home_2_title');
$desc   = get_field('home_2_desc');
$link   = get_field('home_2_link');
$items  = get_field('home_2_items');

if (empty($title) && empty($desc) && empty($items)) {
	return;
}
?>
<section class="home-2 xl:rem:pt-[120px] xl:pb-20 py-13" id="home-2">
	<div class="container-160">
		<div class="wrap-heading grid lg:grid-cols-2 grid-cols-1 gap-base mb-base">
			<div class="col-left">
				<div class="wrap-title">
					<?php if (!empty($stroke)) : ?>
						<span class="title-stroke" aria-hidden="true"><?php echo esc_html($stroke); ?></span>
					<?php endif; ?>
					<?php if (!empty($title)) : ?>
						<h2 class="block-title"><?php echo wp_kses($title, array('span' => array(), 'br' => array())); ?></h2>
					<?php endif; ?>
				</div>
			</div>
			<div class="col-right">
				<div class="wrapper-main grid xl:grid-cols-[calc(542/780*100%)_1fr] items-center grid-cols-1 gap-5">
					<div class="col-left">
						<?php if (!empty($desc)) : ?>
							<div class="format-content body-2"><?php echo wp_kses_post($desc); ?></div>
						<?php endif; ?>
					</div>
					<?php if (!empty($link['url'])) : ?>
						<div class="col-right">
							<a class="btn btn-primary style-default w-max" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
								<span><?php echo esc_html(!empty($link['title']) ? $link['title'] : __('Tìm hiểu thêm', 'canhcamtheme')); ?></span>
								<div class="icon"></div>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<?php if (!empty($items) && is_array($items)) : ?>
			<div class="wrap-core-values">
				<?php foreach ($items as $item) :
					$img    = !empty($item['item_image']) ? $item['item_image'] : '';
					$letter = !empty($item['item_letter']) ? $item['item_letter'] : '';
					$ititle = !empty($item['item_title']) ? $item['item_title'] : '';
					$idesc  = !empty($item['item_desc']) ? $item['item_desc'] : '';
				?>
					<div class="item-wrapper">
						<div class="item">
							<?php if (!empty($img)) : ?>
								<div class="image">
									<?php echo get_image_attrachment($img, 'image', array('alt' => $ititle)); ?>
								</div>
							<?php endif; ?>
							<div class="item-content">
								<?php if ($letter !== '') : ?>
									<div class="letter"><?php echo esc_html($letter); ?></div>
								<?php endif; ?>
								<div class="wrap-inner">
									<?php if ($ititle !== '') : ?>
										<div class="title"><?php echo esc_html($ititle); ?></div>
									<?php endif; ?>
									<div class="line"></div>
									<?php if ($idesc !== '') : ?>
										<div class="ctn"><?php echo wp_kses_post($idesc); ?></div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
