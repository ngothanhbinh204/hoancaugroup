<?php
/**
 * Recruitment List Section Job: Cơ hội nghề nghiệp (GET filter + 10/page pagination).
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
$per_page        = 10;

$tax_query = array('relation' => 'AND');
if ($filter_industry > 0) {
	$tax_query[] = array(
		'taxonomy' => 'recruitment_industry',
		'field'    => 'term_id',
		'terms'    => $filter_industry,
	);
}
if ($filter_location > 0) {
	$tax_query[] = array(
		'taxonomy' => 'recruitment_location',
		'field'    => 'term_id',
		'terms'    => $filter_location,
	);
}

$query_args = array(
	'post_type'      => 'recruitment',
	'post_status'    => 'publish',
	'posts_per_page' => $per_page,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => ($filter_posted === 'oldest') ? 'ASC' : 'DESC',
);
if (count($tax_query) > 1) {
	$query_args['tax_query'] = $tax_query;
}

$jobs_query = new WP_Query($query_args);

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
			<h2 class="block-title heading-1 text-center text-Primary-1 tracking-[-0.96px] mb-10"><?php echo esc_html($title); ?></h2>
		<?php endif; ?>

		<form class="wrap-filter flex items-center justify-center gap-6 mb-10" method="get" action="<?php echo esc_url(get_permalink()); ?>">
			<div class="label heading-8 font-extrabold text-Primary-1 uppercase tracking-[1.2px] shrink-0"><?php echo esc_html__('Tìm kiếm', 'canhcamtheme'); ?></div>
			<div class="select-filter">
				<select name="industry">
					<option value=""><?php echo esc_html__('Ngành nghề', 'canhcamtheme'); ?></option>
					<?php if (!empty($industry_terms) && !is_wp_error($industry_terms)) : ?>
						<?php foreach ($industry_terms as $term) : ?>
							<option value="<?php echo esc_attr($term->term_id); ?>"<?php selected($filter_industry, (int) $term->term_id); ?>><?php echo esc_html($term->name); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="select-filter">
				<select name="location">
					<option value=""><?php echo esc_html__('Địa điểm', 'canhcamtheme'); ?></option>
					<?php if (!empty($location_terms) && !is_wp_error($location_terms)) : ?>
						<?php foreach ($location_terms as $term) : ?>
							<option value="<?php echo esc_attr($term->term_id); ?>"<?php selected($filter_location, (int) $term->term_id); ?>><?php echo esc_html($term->name); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="select-filter">
				<select name="posted">
					<option value="newest"<?php selected($filter_posted, 'newest'); ?>><?php echo esc_html__('Mới nhất', 'canhcamtheme'); ?></option>
					<option value="oldest"<?php selected($filter_posted, 'oldest'); ?>><?php echo esc_html__('Cũ nhất', 'canhcamtheme'); ?></option>
				</select>
			</div>
			<button class="btn btn-primary shrink-0" type="submit">
				<span><?php echo esc_html__('TÌM KIẾM', 'canhcamtheme'); ?></span>
				<div class="icon"></div>
			</button>
		</form>

		<?php if ($jobs_query->have_posts()) : ?>
			<div class="career-table table-responsive">
				<table>
					<thead>
						<tr>
							<th class="col-stt"><?php echo esc_html__('STT', 'canhcamtheme'); ?></th>
							<th class="col-role"><?php echo esc_html__('Chức vụ', 'canhcamtheme'); ?></th>
							<th class="col-industry"><?php echo esc_html__('Ngành nghề', 'canhcamtheme'); ?></th>
							<th class="col-location"><?php echo esc_html__('Địa điểm', 'canhcamtheme'); ?></th>
							<th class="col-date"><?php echo esc_html__('Ngày đăng tuyển', 'canhcamtheme'); ?></th>
							<th class="col-action"></th>
						</tr>
					</thead>
					<tbody>
						<?php
						$row_idx = (($paged - 1) * $per_page) + 1;
						while ($jobs_query->have_posts()) :
							$jobs_query->the_post();
							get_template_part('template-parts/cards/card-recruitment', null, array(
								'post_id' => get_the_ID(),
								'index'   => $row_idx,
							));
							$row_idx++;
						endwhile;
						wp_reset_postdata();
						?>
					</tbody>
				</table>
			</div>
			<?php
			if (function_exists('wp_bootstrap_pagination')) {
				wp_bootstrap_pagination(array(
					'custom_query'  => $jobs_query,
					'before_output' => '<div class="pagination flex-center mt-base"><ul>',
					'after_output'  => '</ul></div>',
				));
			}
			?>
		<?php else : ?>
			<p class="text-center body-1 text-Utility-gray-600"><?php echo esc_html__('Hiện chưa có vị trí tuyển dụng phù hợp.', 'canhcamtheme'); ?></p>
		<?php endif; ?>
	</div>
</section>
