<?php
/**
 * Atomic Card: Industry (industries-list item).
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'post_id'   => get_the_ID(),
		'excerpt'   => '',
		'btn_label' => __('Tìm hiểu thêm', 'canhcamtheme'),
	)
);

$post_id = absint($args['post_id']);
if (!$post_id) {
	return;
}

$permalink = get_permalink($post_id);
$title     = get_the_title($post_id);
$excerpt   = $args['excerpt'] !== '' ? $args['excerpt'] : get_the_excerpt($post_id);
?>
<div class="item">
	<div class="container-160">
		<div class="wrapper">
			<div class="col-img" data-aos="fade-right" data-aos-anchor-placement="center-bottom">
				<a class="img img-ratio ratio:pt-[480_1056] zoom-img-medium block" href="<?php echo esc_url($permalink); ?>">
					<?php echo get_image_post($post_id, 'image', array('alt' => $title)); ?>
				</a>
			</div>
			<div class="col-content" data-aos="fade-left" data-aos-anchor-placement="center-bottom">
				<div class="wrap-text flex flex-col gap-4">
					<h3 class="title title-30 uppercase text-Primary-1 font-extrabold tracking-[-0.6px]"><?php echo esc_html($title); ?></h3>
					<?php if (!empty($excerpt)) : ?>
						<div class="ctn body-1"><?php echo wp_kses_post($excerpt); ?></div>
					<?php endif; ?>
				</div>
				<div class="wrap-button">
					<a class="btn btn-primary" href="<?php echo esc_url($permalink); ?>">
						<span><?php echo esc_html($args['btn_label']); ?></span>
						<div class="icon"></div>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
