<?php
/**
 * Sustainable Development Section 5: Lộ trình & Tài liệu.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_sd_5')) {
	return;
}

$items = get_field('sd_5_items');
if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="sustainable-development-5 xl:rem:pt-[30px] xl:pb-20 pb-10 pt-0">
	<div class="container-160">
		<div class="wrapper grid md:grid-cols-2 grid-cols-1 xl:gap-8 gap-4">
			<?php foreach ($items as $idx => $item) :
				$img    = !empty($item['item_image']) ? $item['item_image'] : '';
				$ititle = !empty($item['item_title']) ? $item['item_title'] : '';
				$idesc  = !empty($item['item_desc']) ? $item['item_desc'] : '';
				$file   = !empty($item['item_file']) ? $item['item_file'] : array();
				$link   = !empty($item['item_link']) ? $item['item_link'] : array();
				$dl_url = !empty($file['url']) ? $file['url'] : (!empty($link['url']) ? $link['url'] : '');
				$dl_txt = !empty($link['title']) ? $link['title'] : __('Tải về', 'canhcamtheme');
				$delay  = $idx * 200;
			?>
				<div class="item" data-aos="zoom-in-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
					<?php if (!empty($img)) : ?>
						<div class="img">
							<span class="img-ratio ratio:pt-[414_784]">
								<?php echo get_image_attrachment($img, 'image', array('alt' => $ititle)); ?>
							</span>
						</div>
					<?php endif; ?>
					<div class="content xl:p-8 p-4 bg-Secondary-bg flex flex-col gap-5">
						<?php if ($ititle !== '') : ?>
							<h3 class="title title-30 font-semibold tracking-[-0.6px]"><?php echo esc_html($ititle); ?></h3>
						<?php endif; ?>
						<?php if ($idesc !== '') : ?>
							<div class="ctn body-1"><?php echo wp_kses_post($idesc); ?></div>
						<?php endif; ?>
						<?php if ($dl_url !== '') : ?>
							<div class="wrap-btn">
								<a class="btn btn-primary" href="<?php echo esc_url($dl_url); ?>"<?php echo !empty($file['url']) ? ' download target="_blank" rel="noopener"' : (!empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''); ?>>
									<span><?php echo esc_html($dl_txt); ?></span>
									<div class="icon"></div>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
