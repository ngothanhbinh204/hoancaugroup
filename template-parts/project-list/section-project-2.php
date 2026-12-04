<?php
/**
 * Project List Section 2: Khám phá dự án mới nhất (Tabs project_cat + AJAX filter project_status).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_2')) {
	return;
}

$title = get_field('project_2_title');
$cats  = get_field('project_2_cats');

if (empty($cats) || !is_array($cats)) {
	return;
}

$term_ids = array();
foreach ($cats as $cat) {
	if (is_object($cat) && !empty($cat->term_id)) {
		$term_ids[] = (int) $cat->term_id;
	} elseif (is_numeric($cat)) {
		$term_ids[] = (int) $cat;
	}
}
if (empty($term_ids)) {
	return;
}

// Single Batch Query + In-Memory Grouping (Anti-N+1, ZTR-08)
$all_projects = get_posts(array(
	'post_type'              => 'project',
	'post_status'            => 'publish',
	'posts_per_page'         => -1,
	'orderby'                => 'menu_order date',
	'order'                  => 'DESC',
	'no_found_rows'          => true,
	'ignore_sticky_posts'    => true,
	'update_post_meta_cache' => true,
	'update_post_term_cache' => true,
	'tax_query'              => array(
		array(
			'taxonomy' => 'project_cat',
			'field'    => 'term_id',
			'terms'    => $term_ids,
		),
	),
));

$grouped_projects = array_fill_keys($term_ids, array());
foreach ($all_projects as $proj) {
	$p_terms = wp_get_post_terms($proj->ID, 'project_cat', array('fields' => 'ids'));
	if (is_wp_error($p_terms)) {
		continue;
	}
	foreach ($p_terms as $tid) {
		if (isset($grouped_projects[$tid])) {
			$grouped_projects[$tid][] = $proj;
		}
	}
}

$status_terms = get_terms(array(
	'taxonomy'   => 'project_status',
	'hide_empty' => true,
));
?>
<section class="project-2 xl:pt-20 pt-10" data-toggle="tabslet">
	<div class="container-160">
		<div class="wrap-heading mb-base">
			<?php if (!empty($title)) : ?>
				<h2 class="block-title text-center mb-base"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>
			<div class="wrap-tabslet mb-base flex items-center justify-center gap-15 -md:flex-col -md:items-stretch -md:gap-3 -md:mb-6">
				<div class="nav-primary style-secondary">
					<ul class="tabslet-tab">
						<?php foreach ($cats as $idx => $cat) :
							$term_obj = is_object($cat) ? $cat : get_term((int) $cat, 'project_cat');
							if (!$term_obj || is_wp_error($term_obj)) {
								continue;
							}
						?>
							<li<?php echo $idx === 0 ? ' class="active"' : ''; ?>>
								<a href="#project-tab<?php echo esc_attr($idx + 1); ?>" data-cat-id="<?php echo esc_attr($term_obj->term_id); ?>"><?php echo esc_html($term_obj->name); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="wrap-filter flex items-center gap-3 w-full md:w-auto">
					<div class="select-project flex-1 md:flex-none">
						<select name="service" id="service">
							<option value="0"><?php echo esc_html__('Trạng thái', 'canhcamtheme'); ?></option>
							<?php if (!empty($status_terms) && !is_wp_error($status_terms)) : ?>
								<?php foreach ($status_terms as $st) : ?>
									<option value="<?php echo esc_attr($st->term_id); ?>"><?php echo esc_html($st->name); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>
				</div>
			</div>
		</div>

		<?php foreach ($cats as $idx => $cat) :
			$term_obj = is_object($cat) ? $cat : get_term((int) $cat, 'project_cat');
			if (!$term_obj || is_wp_error($term_obj)) {
				continue;
			}
			$tab_projects = isset($grouped_projects[(int) $term_obj->term_id]) ? $grouped_projects[(int) $term_obj->term_id] : array();
		?>
			<div class="tabslet-content<?php echo $idx === 0 ? ' active' : ''; ?>" id="project-tab<?php echo esc_attr($idx + 1); ?>">
				<div class="slide-project-grid relative">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php foreach ($tab_projects as $proj) : ?>
								<div class="swiper-slide">
									<?php get_template_part('template-parts/cards/card-project', null, array('post_id' => $proj->ID)); ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="wrap-button-slide">
						<div class="btn btn-sw-1 btn-prev"></div>
						<div class="btn btn-sw-1 btn-next"></div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
