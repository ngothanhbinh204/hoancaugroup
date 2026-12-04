<?php
/**
 * News List Section: Danh sách tin tức & phân trang (category.php).
 *
 * @package Canhcam
 */

$queried_term = get_queried_object();
$current_id   = (!empty($queried_term->term_id)) ? (int) $queried_term->term_id : 0;
$root_id      = ($current_id && !empty($queried_term->parent)) ? (int) $queried_term->parent : $current_id;

$child_terms = array();
if ($root_id) {
	$child_terms = get_terms(array(
		'taxonomy'   => 'category',
		'parent'     => $root_id,
		'hide_empty' => true,
	));
}
if (empty($child_terms) || is_wp_error($child_terms)) {
	$child_terms = get_terms(array(
		'taxonomy'   => 'category',
		'parent'     => 0,
		'hide_empty' => true,
	));
}

global $wp_query;
$posts_list = $wp_query->posts;
$paged      = max(1, (int) get_query_var('paged'));
$is_first_page_desktop = ($paged === 1 && count($posts_list) > 0);
?>
<section class="news section-py">
	<div class="container-160">
		<div class="wrap-heading text-center mb-base">
			<h2 class="block-title mb-base"><?php echo esc_html(single_cat_title('', false)); ?></h2>
			<?php if (!empty($child_terms) && !is_wp_error($child_terms)) : ?>
				<div class="nav-primary style-secondary">
					<ul>
						<?php if ($root_id) : ?>
							<li<?php echo $current_id === $root_id ? ' class="active"' : ''; ?>>
								<a href="<?php echo esc_url(get_term_link($root_id, 'category')); ?>"><?php echo esc_html__('Tất cả', 'canhcamtheme'); ?></a>
							</li>
						<?php endif; ?>
						<?php foreach ($child_terms as $term_item) : ?>
							<li<?php echo $current_id === (int) $term_item->term_id ? ' class="active"' : ''; ?>>
								<a href="<?php echo esc_url(get_term_link($term_item)); ?>"><?php echo esc_html($term_item->name); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>

		<?php if (!empty($posts_list)) : ?>
			<?php if ($is_first_page_desktop) :
				$featured_first = $posts_list[0];
				$featured_small = array_slice($posts_list, 1, 3);
				$grid_posts     = array_slice($posts_list, 4);
			?>
				<div class="wrapper-main md:grid hidden xl:grid-cols-2 grid-cols-1 gap-6 xl:rem:gap-[55px]">
					<div class="col-left">
						<div class="item h-full">
							<?php get_template_part('template-parts/cards/card-news', null, array(
								'post_id' => $featured_first->ID,
								'variant' => 'big',
							)); ?>
						</div>
					</div>
					<?php if (!empty($featured_small)) : ?>
						<div class="col-right flex flex-col gap-5">
							<?php foreach ($featured_small as $spost) : ?>
								<div class="item h-full">
									<?php get_template_part('template-parts/cards/card-news', null, array(
										'post_id' => $spost->ID,
										'variant' => 'small',
									)); ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if (!empty($grid_posts)) : ?>
					<div class="wrap-lists hidden md:grid grid-cols-1 md:grid-cols-3 xl:rem:gap-[33px] gap-6 mt-base">
						<?php foreach ($grid_posts as $gpost) : ?>
							<?php get_template_part('template-parts/cards/card-news', null, array(
								'post_id'      => $gpost->ID,
								'variant'      => 'grid',
								'show_excerpt' => false,
							)); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="wrap-lists grid md:hidden grid-cols-1 gap-6 mt-base">
					<?php foreach ($posts_list as $mpost) : ?>
						<?php get_template_part('template-parts/cards/card-news', null, array(
							'post_id'      => $mpost->ID,
							'variant'      => 'grid',
							'show_excerpt' => false,
						)); ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="wrap-lists grid grid-cols-1 md:grid-cols-3 xl:rem:gap-[33px] gap-6 mt-base">
					<?php foreach ($posts_list as $gpost) : ?>
						<?php get_template_part('template-parts/cards/card-news', null, array(
							'post_id'      => $gpost->ID,
							'variant'      => 'grid',
							'show_excerpt' => false,
						)); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			if (function_exists('wp_bootstrap_pagination')) {
				wp_bootstrap_pagination(array(
					'before_output' => '<div class="pagination flex-center mt-base"><ul>',
					'after_output'  => '</ul></div>',
				));
			}
			?>
		<?php else : ?>
			<p class="text-center body-1 text-Utility-gray-600"><?php echo esc_html__('Chưa có bài viết nào trong chuyên mục này.', 'canhcamtheme'); ?></p>
		<?php endif; ?>
	</div>
</section>
