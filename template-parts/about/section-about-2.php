<?php
/**
 * About Page Section 2: Tầm nhìn - Sứ mệnh.
 *
 * @package Canhcam
 */

$post_id = get_the_ID();
if (!function_exists('get_field') || !get_field('show_about_2', $post_id)) {
	return;
}

$sec_id = ltrim((string) get_field('about_2_section_id', $post_id), '#');
$items  = get_field('about_2_items', $post_id);

if (empty($items) || !is_array($items)) {
	return;
}
?>
<section class="about-2"<?php echo $sec_id !== '' ? ' id="' . esc_attr($sec_id) . '"' : ''; ?>>
	<div class="wrapper grid lg:grid-cols-2 grid-cols-1">
		<?php foreach ($items as $idx => $item) :
			$img   = !empty($item['item_image']) ? $item['item_image'] : '';
			$title = !empty($item['item_title']) ? (string) $item['item_title'] : '';
			$desc  = !empty($item['item_desc']) ? (string) $item['item_desc'] : '';
			$link  = !empty($item['item_link']) ? $item['item_link'] : array();
			$delay = $idx * 200;
		?>
			<div class="box-vision" data-aos="zoom-in-up" data-aos-delay="<?php echo esc_attr($delay); ?>" data-aos-anchor-placement="center-bottom">
				<?php if (!empty($img)) : ?>
					<div class="img">
						<?php if (!empty($link['url'])) : ?>
							<a class="img-ratio ratio:pt-[810_960]" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
								<?php echo get_image_attrachment($img, 'image', array('alt' => $title)); ?>
							</a>
						<?php else : ?>
							<div class="img-ratio ratio:pt-[810_960]">
								<?php echo get_image_attrachment($img, 'image', array('alt' => $title)); ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="content">
					<div class="panel">
						<div class="inner text-center">
							<?php if ($title !== '') : ?>
								<h2 class="title heading-1 uppercase tracking-[-0.96px] font-bold"><?php echo esc_html($title); ?></h2>
							<?php endif; ?>
							<?php if (!empty_content($desc)) : ?>
								<div class="expander">
									<div class="expander-content">
										<div class="ctn body-1 font-medium mt-5">
											<?php echo wp_kses_post($desc); ?>
										</div>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
