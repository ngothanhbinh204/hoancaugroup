<?php
/**
 * Global Breadcrumb Module.
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'class' => '',
	)
);
$extra_class = ($args['class'] !== '' && $args['class'] !== 'global-breadcrumb') ? ' ' . $args['class'] : '';
?>
<section class="global-breadcrumb">
	<div class="container-160">
		<?php if (function_exists('rank_math_the_breadcrumbs')) : ?>
			<?php rank_math_the_breadcrumbs(); ?>
		<?php else : ?>
			<nav class="rank-math-breadcrumb" aria-label="breadcrumbs">
				<p>
					<a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__('Trang chủ', 'canhcamtheme'); ?></a>
					<span class="separator"> / </span>
					<span class="last"><?php echo esc_html(wp_get_document_title()); ?></span>
				</p>
			</nav>
		<?php endif; ?>
	</div>
</section>
