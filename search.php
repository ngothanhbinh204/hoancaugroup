<?php
/**
 * Search Results Template (all public post types except banner & page).
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/breadcrumb');

global $wp_query;
?>
<section class="news section-py">
	<div class="container-160">
		<div class="wrap-heading text-center mb-base">
			<h1 class="block-title mb-4"><?php echo esc_html__('Tìm kiếm', 'canhcamtheme'); ?></h1>
			<p class="body-1 text-Utility-gray-600">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__('Kết quả tìm kiếm cho từ khóa: "%s"', 'canhcamtheme'),
					esc_html(get_search_query())
				);
				?>
			</p>
		</div>

		<?php if (have_posts()) : ?>
			<div class="wrap-lists grid grid-cols-1 md:grid-cols-3 xl:rem:gap-[33px] gap-6 mt-base">
				<?php
				while (have_posts()) :
					the_post();
					$ptype = get_post_type();
					if ($ptype === 'project') {
						get_template_part('template-parts/cards/card-project', null, array('post_id' => get_the_ID()));
					} else {
						get_template_part('template-parts/cards/card-news', null, array(
							'post_id'      => get_the_ID(),
							'variant'      => 'grid',
							'show_excerpt' => true,
						));
					}
				endwhile;
				?>
			</div>
			<?php
			if (function_exists('wp_bootstrap_pagination')) {
				wp_bootstrap_pagination(array(
					'before_output' => '<div class="pagination flex-center mt-base"><ul>',
					'after_output'  => '</ul></div>',
				));
			}
			?>
		<?php else : ?>
			<p class="text-center body-1 text-Utility-gray-600"><?php echo esc_html__('Không tìm thấy kết quả phù hợp.', 'canhcamtheme'); ?></p>
		<?php endif; ?>
	</div>
</section>
<div class="default-container-js container"></div>
<?php
get_footer();
