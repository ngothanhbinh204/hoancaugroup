<?php
/**
 * AJAX Handlers for Project Filtering (Home & ProjectList).
 *
 * @package Canhcam
 */

/**
 * Filter projects by project_cat and project_status via AJAX.
 *
 * @return void
 */
function canhcam_ajax_filter_projects()
{
	check_ajax_referer('canhcam_ajax_nonce', 'nonce');

	$cat_id    = isset($_POST['cat_id']) ? absint($_POST['cat_id']) : 0;
	$status_id = isset($_POST['status_id']) ? absint($_POST['status_id']) : 0;
	$context   = isset($_POST['context']) ? sanitize_key(wp_unslash($_POST['context'])) : 'home';
	$limit     = ($context === 'home') ? 5 : -1;

	$tax_query = array('relation' => 'AND');
	if ($cat_id > 0) {
		$tax_query[] = array(
			'taxonomy' => 'project_cat',
			'field'    => 'term_id',
			'terms'    => $cat_id,
		);
	}
	if ($status_id > 0) {
		$tax_query[] = array(
			'taxonomy' => 'project_status',
			'field'    => 'term_id',
			'terms'    => $status_id,
		);
	}

	$query_args = array(
		'post_type'              => 'project',
		'post_status'            => 'publish',
		'posts_per_page'         => $limit,
		'orderby'                => 'menu_order date',
		'order'                  => 'DESC',
		'no_found_rows'          => true,
		'ignore_sticky_posts'    => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => false,
	);
	if (count($tax_query) > 1) {
		$query_args['tax_query'] = $tax_query;
	}

	$query = new WP_Query($query_args);

	ob_start();
	if ($context === 'home') {
		$desktop_list = '';
		$desktop_imgs = '';
		$mobile_slides = '';

		if ($query->have_posts()) {
			$idx = 1;
			while ($query->have_posts()) {
				$query->the_post();
				$pid       = get_the_ID();
				$title     = get_the_title($pid);
				$permalink = get_permalink($pid);
				$location  = function_exists('get_field') ? (string) get_field('project_location', $pid) : '';
				$active_cls = ($idx === 1) ? ' active' : '';

				$desktop_list .= '<div class="item' . $active_cls . '" tab-item="parent" tab-item-value="' . esc_attr($idx) . '">';
				$desktop_list .= '<div class="title text-Primary-2 font-bold rem:text-[24px] relative z-2"><span>' . esc_html($title) . '</span></div>';
				if ($location !== '') {
					$desktop_list .= '<div class="wrap-content relative z-2"><a class="flex items-center gap-2 text-Primary-2" href="' . esc_url($permalink) . '"><div class="icon"><span class="material-symbols-outlined">location_on</span></div><span class="body-1">' . esc_html($location) . '</span></a></div>';
				}
				$desktop_list .= '<div class="img lg:hidden block"><a class="img-ratio ratio:pt-[760_880]" href="' . esc_url($permalink) . '">' . get_image_post($pid, 'image', array('alt' => $title)) . '</a></div>';
				$desktop_list .= '</div>';

				$desktop_imgs .= '<a class="absolute inset-0 bg-neutral-50 overflow-hidden' . $active_cls . '" href="' . esc_url($permalink) . '" tab-content="parent" tab-content-value="' . esc_attr($idx) . '" no-animation>' . get_image_post($pid, 'image', array('alt' => $title)) . '</a>';

				$mobile_slides .= '<div class="swiper-slide"><div class="project-item"><div class="img"><a class="img-ratio ratio:pt-[300_300]" href="' . esc_url($permalink) . '">' . get_image_post($pid, 'image', array('alt' => $title)) . '</a></div>';
				$mobile_slides .= '<div class="content"><h3 class="title"><a href="' . esc_url($permalink) . '">' . esc_html($title) . '</a></h3>';
				if ($location !== '') {
					$mobile_slides .= '<a class="location" href="' . esc_url($permalink) . '"><div class="icon"><span class="material-symbols-outlined">location_on</span></div><span>' . esc_html($location) . '</span></a>';
				}
				$mobile_slides .= '</div></div></div>';

				$idx++;
			}
			wp_reset_postdata();
		} else {
			$desktop_list = '<p class="body-1 text-Utility-gray-600">' . esc_html__('Không có dự án phù hợp.', 'canhcamtheme') . '</p>';
		}

		wp_send_json_success(array(
			'desktop_list'  => $desktop_list,
			'desktop_imgs'  => $desktop_imgs,
			'mobile_slides' => $mobile_slides,
			'total'         => $query->post_count,
		));
	} else {
		if ($query->have_posts()) {
			while ($query->have_posts()) {
				$query->the_post();
				echo '<div class="swiper-slide">';
				get_template_part('template-parts/cards/card-project', null, array('post_id' => get_the_ID()));
				echo '</div>';
			}
			wp_reset_postdata();
		}
		$html = ob_get_clean();
		wp_send_json_success(array(
			'html'  => $html,
			'total' => $query->post_count,
		));
	}
}
add_action('wp_ajax_canhcam_filter_projects', 'canhcam_ajax_filter_projects');
add_action('wp_ajax_nopriv_canhcam_filter_projects', 'canhcam_ajax_filter_projects');

/**
 * Render recruitment table and pagination HTML for both SSR and AJAX.
 *
 * @param int    $industry_id Taxonomy term ID for recruitment_industry.
 * @param int    $location_id Taxonomy term ID for recruitment_location.
 * @param string $posted      Sort order ('newest' or 'oldest').
 * @param int    $paged       Current page number (1-based).
 * @param string $base_url    Base URL for pagination href fallback.
 * @return string
 */
function canhcam_render_recruitment_results($industry_id = 0, $location_id = 0, $posted = 'newest', $paged = 1, $base_url = '')
{
	$industry_id = absint($industry_id);
	$location_id = absint($location_id);
	$posted      = ($posted === 'oldest') ? 'oldest' : 'newest';
	$paged       = max(1, absint($paged));
	$per_page    = 10;

	$tax_query = array('relation' => 'AND');
	if ($industry_id > 0) {
		$tax_query[] = array(
			'taxonomy' => 'recruitment_industry',
			'field'    => 'term_id',
			'terms'    => $industry_id,
		);
	}
	if ($location_id > 0) {
		$tax_query[] = array(
			'taxonomy' => 'recruitment_location',
			'field'    => 'term_id',
			'terms'    => $location_id,
		);
	}

	$query_args = array(
		'post_type'      => 'recruitment',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => ($posted === 'oldest') ? 'ASC' : 'DESC',
	);
	if (count($tax_query) > 1) {
		$query_args['tax_query'] = $tax_query;
	}

	$jobs_query = new WP_Query($query_args);

	ob_start();
	if ($jobs_query->have_posts()) :
?>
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
		$max_pages = (int) $jobs_query->max_num_pages;
		if ($max_pages > 1) :
			$base = $base_url !== '' ? $base_url : home_url('/');
		?>
			<div class="pagination flex-center mt-base">
				<ul>
					<?php for ($i = 1; $i <= $max_pages; $i++) :
						$label = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
						if ($i === $paged) :
					?>
							<li class="active"><span class="active"><?php echo esc_html($label); ?></span></li>
						<?php else :
							$page_url = add_query_arg(array(
								'industry' => $industry_id ?: null,
								'location' => $location_id ?: null,
								'posted'   => $posted !== 'newest' ? $posted : null,
								'paged'    => $i > 1 ? $i : null,
							), $base);
						?>
							<li><a href="<?php echo esc_url($page_url); ?>" data-page="<?php echo esc_attr($i); ?>"><?php echo esc_html($label); ?></a></li>
						<?php endif; ?>
					<?php endfor; ?>
				</ul>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<p class="text-center body-1 text-Utility-gray-600"><?php echo esc_html__('Hiện chưa có vị trí tuyển dụng phù hợp.', 'canhcamtheme'); ?></p>
<?php
	endif;
	return ob_get_clean();
}

/**
 * AJAX handler for filtering and paginating recruitment jobs.
 *
 * @return void
 */
function canhcam_ajax_filter_recruitment()
{
	check_ajax_referer('canhcam_ajax_nonce', 'nonce');

	$industry_id = isset($_POST['industry']) ? absint($_POST['industry']) : 0;
	$location_id = isset($_POST['location']) ? absint($_POST['location']) : 0;
	$posted      = isset($_POST['posted']) ? sanitize_key(wp_unslash($_POST['posted'])) : 'newest';
	$paged       = isset($_POST['paged']) ? max(1, absint($_POST['paged'])) : 1;
	$base_url    = isset($_POST['base_url']) ? esc_url_raw(wp_unslash($_POST['base_url'])) : '';

	$html = canhcam_render_recruitment_results($industry_id, $location_id, $posted, $paged, $base_url);

	wp_send_json_success(array(
		'html'  => $html,
		'paged' => $paged,
	));
}
add_action('wp_ajax_canhcam_filter_recruitment', 'canhcam_ajax_filter_recruitment');
add_action('wp_ajax_nopriv_canhcam_filter_recruitment', 'canhcam_ajax_filter_recruitment');
