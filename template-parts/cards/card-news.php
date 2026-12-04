<?php
/**
 * Atomic Card: News (news-item-big / news-item-small / news-item grid).
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'post_id'      => get_the_ID(),
		'variant'      => 'small',
		'show_excerpt' => true,
	)
);

$post_id = absint($args['post_id']);
if (!$post_id) {
	return;
}

$permalink = get_permalink($post_id);
$title     = get_the_title($post_id);
$date      = get_the_date('d/m/Y', $post_id);
$excerpt   = !empty($args['show_excerpt']) ? get_the_excerpt($post_id) : '';

if ($args['variant'] === 'big') :
?>
	<div class="news-item-big">
		<div class="img">
			<a class="img-ratio ratio:pt-[584_772] rounded-2 zoom-img" href="<?php echo esc_url($permalink); ?>">
				<?php echo get_image_post($post_id, 'image', array('alt' => $title)); ?>
			</a>
		</div>
		<div class="content text-white">
			<div class="wrap-inner flex flex-col gap-4 p-8">
				<time class="body-3" datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html($date); ?></time>
				<h3 class="title heading-4 font-semibold">
					<a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
				</h3>
				<?php if (!empty($excerpt)) : ?>
					<div class="ctn font-medium">
						<div><?php echo wp_kses_post($excerpt); ?></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php elseif ($args['variant'] === 'grid') : ?>
	<div class="news-item group">
		<div class="img">
			<a class="img-ratio ratio:pt-[339_512] rounded-3 zoom-img" href="<?php echo esc_url($permalink); ?>">
				<?php echo get_image_post($post_id, 'image', array('alt' => $title)); ?>
			</a>
		</div>
		<div class="content flex flex-col gap-2 mt-4">
			<time class="body-3 text-Utility-gray-600" datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html($date); ?></time>
			<h3 class="title heading-6 font-semibold group-hover:text-Primary-1">
				<a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
			</h3>
			<?php if (!empty($excerpt)) : ?>
				<div class="ctn text-Utility-gray-600 line-clamp-2">
					<div><?php echo wp_kses_post($excerpt); ?></div>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php else : ?>
	<div class="news-item-small grid grid-cols-[calc(273/773*100%)_1fr] rounded-2 overflow-hidden group">
		<div class="img">
			<a class="img-ratio ratio:pt-[181_273] rounded-2 zoom-img" href="<?php echo esc_url($permalink); ?>">
				<?php echo get_image_post($post_id, 'image', array('alt' => $title)); ?>
			</a>
		</div>
		<div class="content flex flex-col gap-4 pl-5">
			<time class="body-3 text-Utility-gray-600" datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html($date); ?></time>
			<h3 class="title body-1 font-semibold group-hover:text-Primary-1">
				<a class="line-clamp-2" href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
			</h3>
			<?php if (!empty($excerpt)) : ?>
				<div class="ctn text-Utility-gray-600 line-clamp-2">
					<div><?php echo wp_kses_post($excerpt); ?></div>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>
