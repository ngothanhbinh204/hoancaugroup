<?php
/**
 * Sustainable Development Section 1: ESG & Overview.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_sd_1')) {
	return;
}

$items   = get_field('sd_1_items');
$title   = get_field('sd_1_title');
$content = get_field('sd_1_content');

if (empty($items) && empty($title) && empty($content)) {
	return;
}
?>
<section class="sustainable-development-1 section-py">
	<div class="container">
		<div class="wrapper rem:max-w-[1192px] w-full mx-auto">
			<?php if (!empty($items) && is_array($items)) : ?>
				<div class="wrap-main grid md:grid-cols-3 grid-cols-1 gap-8 mb-base">
					<?php foreach ($items as $idx => $item) :
						$ititle = !empty($item['item_title']) ? $item['item_title'] : '';
						$ivalue = !empty($item['item_value']) ? $item['item_value'] : '';
						$delay  = ($idx + 1) * 200;
					?>
						<div class="item" data-aos="fade-down" data-aos-delay="<?php echo esc_attr($delay); ?>">
							<?php if ($ivalue !== '') : ?>
								<div class="title heading-4 font-bold text-Primary-2 uppercase"><?php echo esc_html($ivalue); ?></div>
							<?php endif; ?>
							<?php if ($ititle !== '') : ?>
								<div class="value xl:rem:text-[128px] lg:rem:text-[120px] md:rem:text-[100px] rem:text-[80px] text-Primary-1 tracking-[-2.56px] uppercase font-bold"><?php echo esc_html($ititle); ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if (!empty($title) || !empty($content)) : ?>
				<div class="overview" data-aos="fade-up" data-aos-delay="800">
					<?php if (!empty($title)) : ?>
						<h2 class="block-title mb-8"><?php echo esc_html($title); ?></h2>
					<?php endif; ?>
					<?php if (!empty($content)) : ?>
						<div class="format-content body-1"><?php echo wp_kses_post($content); ?></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
