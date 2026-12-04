<?php
/**
 * Atomic Card: Project (project-item-primary).
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'post_id'  => get_the_ID(),
		'location' => '',
		'excerpt'  => '',
	)
);

$post_id = absint($args['post_id']);
if (!$post_id) {
	return;
}

$permalink = get_permalink($post_id);
$title     = get_the_title($post_id);
$excerpt   = $args['excerpt'] !== '' ? $args['excerpt'] : get_the_excerpt($post_id);
$location  = $args['location'] !== '' ? $args['location'] : (function_exists('get_field') ? (string) get_field('project_location', $post_id) : '');
?>
<div class="project-item-primary group">
	<div class="img">
		<a class="img-ratio ratio:pt-[339_512] rounded-3" href="<?php echo esc_url($permalink); ?>">
			<?php echo get_image_post($post_id, 'image', array('alt' => $title)); ?>
		</a>
		<?php if (!empty($excerpt)) : ?>
			<div class="content-inner">
				<div class="ctn text-Primary-2">
					<div><?php echo wp_kses_post($excerpt); ?></div>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<div class="content mt-4 flex flex-col gap-2">
		<h3 class="title heading-4 font-bold group-hover:text-Primary-1">
			<a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
		</h3>
		<?php if (!empty($location)) : ?>
			<div class="wrap-location flex items-center gap-2">
				<div class="icon sq-5 flex-center flex-shrink-0">
					<i class="material-symbols-outlined text-xl text-[#666]">location_on</i>
				</div>
				<a class="text-Utility-gray-600 body-1" href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($location); ?></a>
			</div>
		<?php endif; ?>
	</div>
</div>
