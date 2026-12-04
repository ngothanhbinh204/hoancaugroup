<?php
/**
 * About Page Section 3: Giá trị cốt lõi.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_3', $post_id)) {
	return;
}

$sec_id = ltrim((string) get_field('about_3_section_id', $post_id), '#');
$title  = (string) get_field('about_3_title', $post_id);
$items  = get_field('about_3_items', $post_id);

if ($title === '' && empty($items)) {
	return;
}
?>
<section class="about-3 section-py bg-Secondary-bg xl:rem:mt-[70px] mt-base overflow-hidden"<?php echo $sec_id !== '' ? ' id="' . esc_attr($sec_id) . '"' : ''; ?>>
	<div class="container-160">
		<?php if ($title !== '') : ?>
			<h2 class="block-title mb-base text-center" data-aos="fade-up" data-aos-anchor-placement="center-bottom"><?php echo esc_html($title); ?></h2>
		<?php endif; ?>
		<?php if (!empty($items) && is_array($items)) : ?>
			<div class="wrap-core-values" data-aos="fade-up" data-aos-delay="200" data-aos-anchor-placement="center-bottom">
				<?php foreach ($items as $item) :
					$img    = !empty($item['item_image']) ? $item['item_image'] : '';
					$letter = !empty($item['item_letter']) ? (string) $item['item_letter'] : '';
					$it_ttl = !empty($item['item_title']) ? (string) $item['item_title'] : '';
					$desc   = !empty($item['item_desc']) ? (string) $item['item_desc'] : '';
				?>
					<div class="item-wrapper">
						<div class="item">
							<?php if (!empty($img)) : ?>
								<div class="image">
									<?php echo get_image_attrachment($img, 'image', array('alt' => $it_ttl)); ?>
								</div>
							<?php endif; ?>
							<div class="item-content">
								<?php if ($letter !== '') : ?>
									<div class="letter"><?php echo esc_html($letter); ?></div>
								<?php endif; ?>
								<div class="wrap-inner">
									<?php if ($it_ttl !== '') : ?>
										<div class="title"><?php echo esc_html($it_ttl); ?></div>
									<?php endif; ?>
									<div class="line"></div>
									<?php if (!empty_content($desc)) : ?>
										<div class="ctn"><?php echo wp_kses_post($desc); ?></div>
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
