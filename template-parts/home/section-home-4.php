<?php
/**
 * Home Section 4: Lĩnh vực hoạt động (CPT industry).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_home_4')) {
	return;
}

$stroke = get_field('home_4_stroke');
$title  = get_field('home_4_title');
$items  = get_field('home_4_items');

if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="home-4 xl:rem:pt-[120px] xl:pb-20 py-14" id="home-4">
	<div class="container-160">
		<div class="wrap-heading flex-center mb-base">
			<div class="wrap-title">
				<?php if (!empty($stroke)) : ?>
					<span class="title-stroke" aria-hidden="true"><?php echo esc_html($stroke); ?></span>
				<?php endif; ?>
				<?php if (!empty($title)) : ?>
					<h2 class="block-title"><?php echo esc_html($title); ?></h2>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="list flex gap-0.5 -lg:flex-col -lg:gap-2">
		<?php foreach ($items as $item) :
			$pid = is_object($item) ? $item->ID : absint($item);
			if (!$pid) {
				continue;
			}
			$ititle    = get_the_title($pid);
			$permalink = get_permalink($pid);
		?>
			<div class="item-wrapper lg:rem:h-[720px] relative flex items-end flex-1 overflow-hidden">
				<div class="item relative size-full overflow-hidden flex items-end">
					<div class="img absolute inset-0 [&amp;_img]:size-full [&amp;_img]:object-cover">
						<?php echo get_image_post($pid, 'image', array('alt' => $ititle)); ?>
					</div>
					<div class="content text-white relative z-1 w-full">
						<div class="wrapper flex flex-col items-center text-center w-full">
							<div class="title"><?php echo esc_html($ititle); ?></div>
							<div class="wrap-expander-content">
								<div class="expander-content">
									<div class="line"></div>
									<a class="btn btn-more" href="<?php echo esc_url($permalink); ?>">
										<span><?php echo esc_html__('Xem thêm', 'canhcamtheme'); ?></span>
										<div class="icon"><span class="material-symbols-outlined">arrow_right_alt</span></div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
