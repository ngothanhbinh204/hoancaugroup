<?php
/**
 * Home Section 7: Tin tức & Sự kiện (Tabs theo category).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_home_7')) {
	return;
}

$stroke   = get_field('home_7_stroke');
$title    = get_field('home_7_title');
$cats     = get_field('home_7_cats');
$all_link = get_field('home_7_all_link');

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
	'post_type'              => 'post',
	'post_status'            => 'publish',
	'posts_per_page'         => 40,
	'orderby'                => 'date',
	'order'                  => 'DESC',
	'no_found_rows'          => true,
	'ignore_sticky_posts'    => true,
	'update_post_meta_cache' => false,
	'update_post_term_cache' => true,
	'category__in'           => $cat_ids,
));

$grouped_posts = array();
if ($batch_query->have_posts()) {
	while ($batch_query->have_posts()) {
		$batch_query->the_post();
		$pid   = get_the_ID();
		$terms = get_the_category($pid);
		if (!empty($terms)) {
			foreach ($terms as $t) {
				if (in_array((int) $t->term_id, $cat_ids, true)) {
					if (!isset($grouped_posts[$t->term_id])) {
						$grouped_posts[$t->term_id] = array();
					}
					if (count($grouped_posts[$t->term_id]) < 4) {
						$grouped_posts[$t->term_id][] = $pid;
					}
				}
			}
		}
	}
	wp_reset_postdata();
}

$all_url  = !empty($all_link['url']) ? $all_link['url'] : '#';
$all_text = !empty($all_link['title']) ? $all_link['title'] : __('Tìm hiểu thêm', 'canhcamtheme');
?>
<section class="home-7 home-item-animation-zoom section-py relative" id="home-7" data-toggle="tabslet">
	<div class="container-160">
		<div class="wrap-heading flex-center text-center mx-auto mb-base">
			<div class="wrap-title">
				<?php if (!empty($stroke)) : ?>
					<span class="title-stroke" aria-hidden="true"><?php echo esc_html($stroke); ?></span>
				<?php endif; ?>
				<?php if (!empty($title)) : ?>
					<h2 class="block-title"><?php echo esc_html($title); ?></h2>
				<?php endif; ?>
			</div>
		</div>

		<div class="nav-primary mb-base">
			<ul class="tabslet-tab">
				<?php foreach ($cats as $idx => $cat) :
					$term_obj = is_object($cat) ? $cat : get_term(absint($cat), 'category');
					if (!$term_obj || is_wp_error($term_obj)) {
						continue;
					}
					$tab_num = $idx + 1;
				?>
					<li<?php echo $idx === 0 ? ' class="active"' : ''; ?>>
						<a href="#news-tab<?php echo esc_attr($tab_num); ?>"><?php echo esc_html($term_obj->name); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php foreach ($cats as $idx => $cat) :
			$term_obj = is_object($cat) ? $cat : get_term(absint($cat), 'category');
			if (!$term_obj || is_wp_error($term_obj)) {
				continue;
			}
			$tab_num = $idx + 1;
			$pids    = isset($grouped_posts[$term_obj->term_id]) ? $grouped_posts[$term_obj->term_id] : array();
			$tab_url = !empty($all_link['url']) ? $all_link['url'] : get_category_link($term_obj->term_id);
		?>
			<div class="tabslet-content<?php echo $idx === 0 ? ' active' : ''; ?>" id="news-tab<?php echo esc_attr($tab_num); ?>">
				<?php if (!empty($pids)) : ?>
					<div class="wrapper-main md:grid hidden xl:grid-cols-2 grid-cols-1 gap-6 xl:rem:gap-[55px]">
						<div class="col-left">
							<div class="item h-full">
								<?php get_template_part('template-parts/cards/card-news', null, array('post_id' => $pids[0], 'variant' => 'big')); ?>
							</div>
						</div>
						<div class="col-right flex flex-col gap-5">
							<?php foreach (array_slice($pids, 1, 3) as $spid) : ?>
								<div class="item h-full">
									<?php get_template_part('template-parts/cards/card-news', null, array('post_id' => $spid, 'variant' => 'small')); ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="wrap-mobile md:hidden block" stick-to-edge="right">
						<div class="swiper-column-auto relative show-half-mobile medium-gap swiper-loop autoplay">
							<div class="swiper">
								<div class="swiper-wrapper">
									<?php foreach ($pids as $mpid) : ?>
										<div class="swiper-slide">
											<?php get_template_part('template-parts/cards/card-news', null, array('post_id' => $mpid, 'variant' => 'grid')); ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
							<div class="wrap-bottom flex items-center justify-between gap-4 mt-6 pr-5">
								<a class="btn btn-primary style-default" href="<?php echo esc_url($tab_url); ?>">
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
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<?php if (!empty($all_link['url'])) : ?>
			<div class="wrap-btn flex-center mt-base md:flex hidden">
				<a class="btn btn-primary style-default" href="<?php echo esc_url($all_url); ?>"<?php echo !empty($all_link['target']) ? ' target="' . esc_attr($all_link['target']) . '" rel="noopener"' : ''; ?>>
					<span><?php echo esc_html($all_text); ?></span>
					<div class="icon"></div>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
