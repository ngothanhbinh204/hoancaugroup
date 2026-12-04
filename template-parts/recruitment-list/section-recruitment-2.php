<?php
/**
 * Recruitment List Section 2: Tại sao chọn Hoan Cau Group.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_recruitment_2')) {
	return;
}

$subtitle = get_field('recruitment_2_subtitle');
$title    = get_field('recruitment_2_title');
$content  = get_field('recruitment_2_content');
$items    = get_field('recruitment_2_items');

if (empty($title) && empty($content) && empty($items)) {
	return;
}
?>
<section class="recruitment-2">
	<?php if (!empty($subtitle) || !empty($title) || !empty($content)) : ?>
		<div class="container-160">
			<div class="wrap-heading rem:max-w-[1182px] w-full mx-auto text-center">
				<?php if (!empty($subtitle)) : ?>
					<div class="sub-title heading-8 uppercase text-Primary-2 tracking-[1.2px] font-extrabold mb-3"><?php echo esc_html($subtitle); ?></div>
				<?php endif; ?>
				<?php if (!empty($title)) : ?>
					<h2 class="block-title"><?php echo wp_kses($title, array('br' => array())); ?></h2>
				<?php endif; ?>
				<?php if (!empty($content)) : ?>
					<div class="ctn body-1 mt-5"><?php echo wp_kses_post($content); ?></div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if (!empty($items) && is_array($items)) : ?>
		<div class="lists grid xl:grid-cols-3 grid-cols-1 mt-5">
			<?php foreach ($items as $item) :
				$img    = !empty($item['item_image']) ? $item['item_image'] : '';
				$ititle = !empty($item['item_title']) ? $item['item_title'] : '';
				$idesc  = !empty($item['item_content']) ? $item['item_content'] : '';
				$link   = !empty($item['item_link']) ? $item['item_link'] : array();
			?>
				<div class="box-vision">
					<?php if (!empty($img)) : ?>
						<div class="img">
							<?php if (!empty($link['url'])) : ?>
								<a class="img-ratio ratio:pt-[541_640]" href="<?php echo esc_url($link['url']); ?>"<?php echo !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>>
									<?php echo get_image_attrachment($img, 'image', array('alt' => $ititle)); ?>
								</a>
							<?php else : ?>
								<div class="img-ratio ratio:pt-[541_640]">
									<?php echo get_image_attrachment($img, 'image', array('alt' => $ititle)); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="content">
						<div class="panel">
							<div class="inner text-center">
								<?php if ($ititle !== '') : ?>
									<h2 class="title title-30 uppercase tracking-[-0.6px] font-extrabold"><?php echo esc_html($ititle); ?></h2>
								<?php endif; ?>
								<?php if ($idesc !== '') : ?>
									<div class="expander">
										<div class="expander-content">
											<div class="ctn body-1 font-medium mt-5"><?php echo wp_kses_post($idesc); ?></div>
										</div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
