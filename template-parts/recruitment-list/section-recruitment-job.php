<?php
/**
 * Recruitment List Section Job: Cơ hội nghề nghiệp (AJAX filter + AJAX pagination + loading).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_recruitment_job')) {
	return;
}

$title           = get_field('recruitment_job_title');
$filter_industry = isset($_GET['industry']) ? absint($_GET['industry']) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$filter_location = isset($_GET['location']) ? absint($_GET['location']) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$filter_posted   = isset($_GET['posted']) ? sanitize_key(wp_unslash($_GET['posted'])) : 'newest'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$paged           = max(1, (int) get_query_var('paged'));
$page_url        = get_permalink();

$industry_terms = get_terms(array(
	'taxonomy'   => 'recruitment_industry',
	'hide_empty' => true,
));
$location_terms = get_terms(array(
	'taxonomy'   => 'recruitment_location',
	'hide_empty' => true,
));
?>
<section class="recruitment-job section-py bg-Secondary-bg">
	<div class="container-160">
		<?php if (!empty($title)) : ?>
		<h2 class="block-title heading-1 text-center text-Primary-1 tracking-[-0.96px] mb-10">
			<?php echo esc_html($title); ?></h2>
		<?php endif; ?>

		<form class="wrap-filter flex items-center justify-center gap-6 mb-10" method="get"
			action="<?php echo esc_url($page_url); ?>" data-recruitment-filter-form
			data-base-url="<?php echo esc_url($page_url); ?>">
			<div class="label heading-8 font-extrabold text-Primary-1 uppercase tracking-[1.2px] shrink-0">
				<?php echo esc_html__('Tìm kiếm', 'canhcamtheme'); ?></div>
			<div class="select-filter">
				<select name="industry">
					<option value=""><?php echo esc_html__('Ngành nghề', 'canhcamtheme'); ?></option>
					<?php if (!empty($industry_terms) && !is_wp_error($industry_terms)) : ?>
					<?php foreach ($industry_terms as $term) : ?>
					<option value="<?php echo esc_attr($term->term_id); ?>"
						<?php selected($filter_industry, (int) $term->term_id); ?>><?php echo esc_html($term->name); ?>
					</option>
					<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="select-filter">
				<select name="location">
					<option value=""><?php echo esc_html__('Địa điểm', 'canhcamtheme'); ?></option>
					<?php if (!empty($location_terms) && !is_wp_error($location_terms)) : ?>
					<?php foreach ($location_terms as $term) : ?>
					<option value="<?php echo esc_attr($term->term_id); ?>"
						<?php selected($filter_location, (int) $term->term_id); ?>><?php echo esc_html($term->name); ?>
					</option>
					<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="select-filter">
				<select name="posted">
					<option value="newest" <?php selected($filter_posted, 'newest'); ?>>
						<?php echo esc_html__('Mới nhất', 'canhcamtheme'); ?></option>
					<option value="oldest" <?php selected($filter_posted, 'oldest'); ?>>
						<?php echo esc_html__('Cũ nhất', 'canhcamtheme'); ?></option>
				</select>
			</div>
			<button class="btn btn-primary shrink-0" type="submit">
				<span><?php echo esc_html__('TÌM KIẾM', 'canhcamtheme'); ?></span>
				<div class="icon"></div>
			</button>
		</form>

		<div class="recruitment-results-wrap relative">
			<div class="recruitment-loading hidden items-center justify-center absolute inset-0 z-10 bg-Secondary-bg/60"
				aria-hidden="true">
				<span
					class="inline-block w-9 h-9 border-3 border-Primary-1 border-t-transparent rounded-full animate-spin"></span>
			</div>
			<div class="recruitment-results-body transition-opacity duration-200">
				<?php echo canhcam_render_recruitment_results($filter_industry, $filter_location, $filter_posted, $paged, $page_url); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</div>
</section>