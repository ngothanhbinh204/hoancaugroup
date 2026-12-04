<?php
/**
 * Home Section 5: Dự án (Tabs project_cat + AJAX filter project_status).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_home_5')) {
	return;
}

$stroke   = get_field('home_5_stroke');
$title    = get_field('home_5_title');
$cats     = get_field('home_5_cats');
$all_link = get_field('home_5_all_link');

if (empty($cats) || !is_array($cats)) {
	return;
}

$cat_ids = array();
foreach ($cats as $cat) {
	if (is_object($cat) && !empty($cat->term_id)) {
		$cat_ids[] = absint($cat->term_id);
	} elseif (is_numeric($cat)) {
		$cat_ids[] = absint($cat);
	}
}
$cat_ids = array_filter($cat_ids);
if (empty($cat_ids)) {
	return;
}

// Single Batch Query (Anti-N+1, ZTR-08)
$batch_query = new WP_Query(array(
	'post_type'              => 'project',
	'post_status'            => 'publish',
	'posts_per_page'         => 50,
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
			'terms'    => $cat_ids,
		),
	),
));

$grouped_projects = array();
if ($batch_query->have_posts()) {
	while ($batch_query->have_posts()) {
		$batch_query->the_post();
		$pid   = get_the_ID();
		$terms = get_the_terms($pid, 'project_cat');
		if (!empty($terms) && !is_wp_error($terms)) {
			foreach ($terms as $t) {
				if (in_array((int) $t->term_id, $cat_ids, true)) {
					if (!isset($grouped_projects[$t->term_id])) {
						$grouped_projects[$t->term_id] = array();
					}
					if (count($grouped_projects[$t->term_id]) < 5) {
						$grouped_projects[$t->term_id][] = $pid;
					}
				}
			}
		}
	}
	wp_reset_postdata();
}

$status_terms = get_terms(array(
	'taxonomy'   => 'project_status',
	'hide_empty' => false,
));
?>
<section class="home-5 xl:rem:pt-[120px] xl:pb-20 py-10 bg-Primary-1" id="home-5" data-toggle="tabslet" tab-wrapper="parent" tab-mode="mouseenter">
	<div class="container-160">
		<div class="wrap-heading flex-center text-center mb-5 -md:mb-3">
			<div class="wrap-title">
				<?php if (!empty($stroke)) : ?>
					<span class="title-stroke" aria-hidden="true"><?php echo esc_html($stroke); ?></span>
				<?php endif; ?>
				<?php if (!empty($title)) : ?>
					<h2 class="block-title !text-Primary-2"><?php echo esc_html($title); ?></h2>
				<?php endif; ?>
			</div>
		</div>

		<div class="wrap-tabslet mb-base flex items-center justify-center gap-15 -md:flex-col -md:items-stretch -md:gap-3 -md:mb-6">
			<div class="nav-primary">
				<ul class="tabslet-tab">
					<?php foreach ($cats as $idx => $cat) :
						$term_obj = is_object($cat) ? $cat : get_term(absint($cat), 'project_cat');
						if (!$term_obj || is_wp_error($term_obj)) {
							continue;
						}
						$tab_num = $idx + 1;
					?>
						<li<?php echo $idx === 0 ? ' class="active"' : ''; ?>>
							<a href="#tab<?php echo esc_attr($tab_num); ?>" data-cat-id="<?php echo esc_attr($term_obj->term_id); ?>"><?php echo esc_html($term_obj->name); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="wrap-filter flex items-center gap-3 w-full md:w-auto">
				<div class="select-project flex-1 md:flex-none">
					<select name="service" id="service">
						<option value="0"><?php echo esc_html__('Trạng thái', 'canhcamtheme'); ?></option>
						<?php if (!empty($status_terms) && !is_wp_error($status_terms)) :
							foreach ($status_terms as $st) :
						?>
								<option value="<?php echo esc_attr($st->term_id); ?>"><?php echo esc_html($st->name); ?></option>
						<?php
							endforeach;
						endif;
						?>
					</select>
				</div>
				<div class="wrap-nav-tab md:hidden flex items-center gap-1 text-Primary-2 shrink-0">
					<button class="btn-tab-prev flex-center p-0 bg-transparent border-0" type="button" aria-label="<?php echo esc_attr__('Tab trước', 'canhcamtheme'); ?>"><span class="material-symbols-outlined rem:text-[20px] rotate-180">chevron_right</span></button>
					<button class="btn-tab-next flex-center p-0 bg-transparent border-0" type="button" aria-label="<?php echo esc_attr__('Tab sau', 'canhcamtheme'); ?>"><span class="material-symbols-outlined rem:text-[20px]">chevron_right</span></button>
				</div>
			</div>
		</div>

		<?php foreach ($cats as $idx => $cat) :
			$term_obj = is_object($cat) ? $cat : get_term(absint($cat), 'project_cat');
			if (!$term_obj || is_wp_error($term_obj)) {
				continue;
			}
			$tab_num  = $idx + 1;
			$pids     = isset($grouped_projects[$term_obj->term_id]) ? $grouped_projects[$term_obj->term_id] : array();
			$all_url  = !empty($all_link['url']) ? $all_link['url'] : get_term_link($term_obj);
			$all_text = !empty($all_link['title']) ? $all_link['title'] : __('XEM TẤT CẢ DỰ ÁN', 'canhcamtheme');
		?>
			<div class="tabslet-content<?php echo $idx === 0 ? ' active' : ''; ?>" id="tab<?php echo esc_attr($tab_num); ?>">
				<div class="wrapper-main md:grid hidden lg:grid-cols-[calc(472/1600*100%)_1fr] grid-cols-1 gap-8">
					<div class="col-left flex flex-col justify-between">
						<div class="wrap flex flex-col">
							<?php foreach ($pids as $p_idx => $pid) :
								$p_num     = $p_idx + 1;
								$ptitle    = get_the_title($pid);
								$plink     = get_permalink($pid);
								$plocation = (string) get_field('project_location', $pid);
							?>
								<div class="item<?php echo $p_idx === 0 ? ' active' : ''; ?>" tab-item="parent" tab-item-value="<?php echo esc_attr($p_num); ?>">
									<div class="title text-Primary-2 font-bold rem:text-[24px] relative z-2"><span><?php echo esc_html($ptitle); ?></span></div>
									<?php if ($plocation !== '') : ?>
										<div class="wrap-content relative z-2">
											<a class="flex items-center gap-2 text-Primary-2" href="<?php echo esc_url($plink); ?>">
												<div class="icon"><span class="material-symbols-outlined">location_on</span></div>
												<span class="body-1"><?php echo esc_html($plocation); ?></span>
											</a>
										</div>
									<?php endif; ?>
									<div class="img lg:hidden block">
										<a class="img-ratio ratio:pt-[760_880]" href="<?php echo esc_url($plink); ?>">
											<?php echo get_image_post($pid, 'image', array('alt' => $ptitle)); ?>
										</a>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<div class="wrap-button">
							<a class="btn btn-primary style-primary-2" href="<?php echo esc_url($all_url); ?>">
								<span><?php echo esc_html($all_text); ?></span>
								<div class="icon"></div>
							</a>
							<div class="wrap-nav flex items-center gap-1 text-Primary-2 shrink-0">
								<div class="btn btn-prev"><span class="material-symbols-outlined rem:text-[20px] rotate-180">chevron_right</span></div>
								<div class="btn btn-next"><span class="material-symbols-outlined rem:text-[20px]">chevron_right</span></div>
							</div>
						</div>
					</div>
					<div class="col-right">
						<div class="image-ratio ratio:pt-[660_1056] img-ratio h-full overflow-hidden">
							<?php foreach ($pids as $p_idx => $pid) :
								$p_num = $p_idx + 1;
								$plink = get_permalink($pid);
							?>
								<a class="absolute inset-0 bg-neutral-50 overflow-hidden<?php echo $p_idx === 0 ? ' active' : ''; ?>" href="<?php echo esc_url($plink); ?>" tab-content="parent" tab-content-value="<?php echo esc_attr($p_num); ?>" no-animation>
									<?php echo get_image_post($pid, 'image', array('alt' => get_the_title($pid))); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="wrap-mobile md:hidden block" stick-to-edge="right">
					<div class="swiper-column-auto relative show-half-mobile medium-gap swiper-loop autoplay">
						<div class="swiper">
							<div class="swiper-wrapper">
								<?php foreach ($pids as $pid) :
									$ptitle    = get_the_title($pid);
									$plink     = get_permalink($pid);
									$plocation = (string) get_field('project_location', $pid);
								?>
									<div class="swiper-slide">
										<div class="project-item">
											<div class="img">
												<a class="img-ratio ratio:pt-[300_300]" href="<?php echo esc_url($plink); ?>">
													<?php echo get_image_post($pid, 'image', array('alt' => $ptitle)); ?>
												</a>
											</div>
											<div class="content">
												<h3 class="title"><a href="<?php echo esc_url($plink); ?>"><?php echo esc_html($ptitle); ?></a></h3>
												<?php if ($plocation !== '') : ?>
													<a class="location" href="<?php echo esc_url($plink); ?>">
														<div class="icon"><span class="material-symbols-outlined">location_on</span></div>
														<span><?php echo esc_html($plocation); ?></span>
													</a>
												<?php endif; ?>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="wrap-bottom flex items-center justify-between gap-4 mt-6 pr-5">
							<a class="btn btn-primary style-primary-2" href="<?php echo esc_url($all_url); ?>">
								<span><?php echo esc_html($all_text); ?></span>
								<div class="icon"></div>
							</a>
							<div class="wrap-nav flex items-center gap-1 text-Primary-2 shrink-0">
								<div class="btn btn-prev"><span class="material-symbols-outlined rem:text-[20px] rotate-180">chevron_right</span></div>
								<div class="btn btn-next"><span class="material-symbols-outlined rem:text-[20px]">chevron_right</span></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
