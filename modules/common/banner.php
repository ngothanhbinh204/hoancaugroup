<?php
/**
 * Global Banner Module (CPT banner + banner_select_page).
 *
 * Supports 2 modes:
 * - home_slide: Swiper slide banner (video or PC/Mobile image + title + CTA link).
 * - default: Static inner-page banner (PC/Mobile image + title).
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'banner_posts' => array(),
		'banner_class' => 'page-banner-default',
		'force_type'   => '',
	)
);

$banner_posts = $args['banner_posts'];

if (empty($banner_posts)) {
	$queried = get_queried_object();
	if (!empty($queried->term_id) && !empty($queried->taxonomy)) {
		$target_id = $queried->taxonomy . '_' . $queried->term_id;
	} else {
		$target_id = get_the_ID();
	}
	$banner_posts = function_exists('get_field') ? get_field('banner_select_page', $target_id) : array();
}

if (empty($banner_posts) || !is_array($banner_posts)) {
	return;
}

$first_banner_id = is_object($banner_posts[0]) ? $banner_posts[0]->ID : absint($banner_posts[0]);
$detected_type   = function_exists('get_field') ? get_field('banner_type', $first_banner_id) : 'default';
$banner_type     = !empty($args['force_type']) ? $args['force_type'] : ($detected_type ? $detected_type : 'default');

if ($banner_type === 'home_slide') :
	$home_title   = function_exists('get_field') ? get_field('banner_title', $first_banner_id) : '';
	$home_link    = function_exists('get_field') ? get_field('banner_link', $first_banner_id) : array();
	$home_brand   = function_exists('get_field') ? get_field('banner_brand', $first_banner_id) : '';
	$home_say_1   = function_exists('get_field') ? get_field('banner_say_line_1', $first_banner_id) : '';
	$home_say_2   = function_exists('get_field') ? get_field('banner_say_line_2', $first_banner_id) : '';

	$brand_text   = !empty($home_brand) ? $home_brand : __('Hoan Cau Group · Since 1993', 'canhcamtheme');
	$say_line_1   = !empty($home_say_1) ? $home_say_1 : __('Hơn ba thập kỷ kiến tạo giá trị', 'canhcamtheme');
	$say_line_2   = !empty($home_say_2) ? $home_say_2 : __('Tập đoàn kinh tế đa ngành - Hình thành năm 1993', 'canhcamtheme');
	$link_url     = !empty($home_link['url']) ? $home_link['url'] : '#home-2';
	$link_title   = !empty($home_link['title']) ? $home_link['title'] : __('Tìm hiểu thêm', 'canhcamtheme');
	$link_tgt     = !empty($home_link['target']) ? $home_link['target'] : '';
?>
	<section class="home-1" id="home-1">
		<div class="home-1-pin">
			<div class="home-1-strip">
				<?php foreach ($banner_posts as $index => $item) :
					$item_id    = is_object($item) ? $item->ID : absint($item);
					$media_type = function_exists('get_field') ? get_field('banner_media_type', $item_id) : 'image';
					$img_pc     = function_exists('get_field') ? get_field('banner_image_pc', $item_id) : '';
					$img_mb     = function_exists('get_field') ? get_field('banner_image_mobile', $item_id) : '';
					$video      = function_exists('get_field') ? get_field('banner_video', $item_id) : '';
				?>
					<figure class="home-1-frame<?php echo $index === 0 ? ' is-main' : ''; ?>">
						<?php if ($media_type === 'video' && !empty($video['url'])) : ?>
							<video class="w-full h-full object-cover" src="<?php echo esc_url($video['url']); ?>" autoplay muted loop playsinline></video>
						<?php else : ?>
							<?php
							if (!empty($img_pc)) {
								echo get_image_attrachment($img_pc, 'image', array(
									'class' => !empty($img_mb) ? 'w-full h-full object-cover hidden md:block' : 'w-full h-full object-cover',
									'alt'   => get_the_title($item_id),
								));
							}
							if (!empty($img_mb)) {
								echo get_image_attrachment($img_mb, 'image', array(
									'class' => 'w-full h-full object-cover md:hidden',
									'alt'   => get_the_title($item_id),
								));
							}
							?>
						<?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>
			<div class="home-1-shade"></div>
			<div class="home-1-copy">
				<div class="container-160">
					<div class="wrap-copy">
						<?php if (!empty($brand_text)) : ?>
							<div class="brand heading-8 uppercase tracking-[2.4px] font-extrabold text-Primary-1"><?php echo esc_html($brand_text); ?></div>
						<?php endif; ?>
						<?php if (!empty($home_title)) : ?>
							<h1 class="title heading-banner uppercase text-white font-extrabold"><?php echo wp_kses_post($home_title); ?></h1>
						<?php endif; ?>
						<?php if (!empty($home_link['url'])) : ?>
							<div class="wrap-btn">
								<a class="btn btn-primary style-default" href="<?php echo esc_url($link_url); ?>"<?php echo $link_tgt ? ' target="' . esc_attr($link_tgt) . '" rel="noopener"' : ''; ?>>
									<span><?php echo esc_html($link_title); ?></span>
									<div class="icon"></div>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<svg class="home-1-veil" aria-hidden="true" focusable="false">
				<defs>
					<mask id="home1VeilMask" maskUnits="userSpaceOnUse">
						<rect id="home1VeilRect" x="0" y="0" fill="#fff"></rect>
						<g id="home1VeilWords" fill="#000"></g>
					</mask>
				</defs>
				<rect id="home1VeilFill" x="0" y="0" fill="#F4F1E9" mask="url(#home1VeilMask)"></rect>
			</svg>
			<div class="home-1-say">
				<?php if (!empty($say_line_1)) : ?>
					<div class="line-1 title-30 font-medium tracking-[-0.6px] text-Primary-1"><?php echo esc_html($say_line_1); ?></div>
				<?php endif; ?>
				<?php if (!empty($say_line_2)) : ?>
					<div class="line-2 xl:rem:text-[40px] rem:text-[28px] font-semibold tracking-[-0.8px] text-Primary-1"><?php echo esc_html($say_line_2); ?></div>
				<?php endif; ?>
			</div>
			<div class="home-1-cue" aria-hidden="true"><span><?php esc_html_e('SCROLL', 'canhcamtheme'); ?></span><i></i></div>
			<script id="home1VeilData" type="application/json">{"l1":[0,628,1013,1197],"l2":[696,1156,978,1197],"all":[0,1156,978,1197]}</script>
		</div>
	</section>
<?php
else :
	$img_pc         = function_exists('get_field') ? get_field('banner_image_pc', $first_banner_id) : '';
	$img_mb         = function_exists('get_field') ? get_field('banner_image_mobile', $first_banner_id) : '';
	$title          = function_exists('get_field') ? get_field('banner_title', $first_banner_id) : '';
	$about_year          = function_exists('get_field') ? (string) get_field('banner_about_year', $first_banner_id) : '';
	$about_subtitle      = function_exists('get_field') ? (string) get_field('banner_about_subtitle', $first_banner_id) : '';
	$project_intro_title = function_exists('get_field') ? get_field('banner_project_intro_title', $first_banner_id) : '';
	$project_main_title  = function_exists('get_field') ? (string) get_field('banner_project_main_title', $first_banner_id) : '';
	$project_main_desc   = function_exists('get_field') ? get_field('banner_project_main_desc', $first_banner_id) : '';
	$project_link        = function_exists('get_field') ? get_field('banner_link', $first_banner_id) : array();
	if (empty($img_pc) && empty($img_mb) && empty($title) && empty($about_year) && empty($about_subtitle) && empty($project_intro_title) && empty($project_main_title)) {
		return;
	}
	$is_about_banner   = ($banner_type === 'about' || $args['banner_class'] === 'page-banner-about');
	$is_project_banner = ($banner_type === 'project' || $args['banner_class'] === 'page-banner-project');
?>
	<?php if ($is_about_banner) : ?>
	<section class="page-banner-about">
	<?php elseif ($is_project_banner) : ?>
	<section class="page-banner-project">
	<?php elseif ($args['banner_class'] === 'page-banner-main') : ?>
	<section class="page-banner-main">
	<?php elseif ($args['banner_class'] === 'page-banner-default') : ?>
	<section class="page-banner-default">
	<?php else : ?>
	<section class="<?php echo esc_attr($args['banner_class']); ?>">
	<?php endif; ?>
		<div class="img img-ratio ratio:pt-[1080_1920]">
			<?php
			if (!empty($img_pc)) {
				echo get_image_attrachment($img_pc, 'image', array(
					'class' => !empty($img_mb) ? 'hidden md:block' : '',
					'alt'   => get_the_title($first_banner_id),
				));
			}
			if (!empty($img_mb)) {
				echo get_image_attrachment($img_mb, 'image', array(
					'class' => 'md:hidden',
					'alt'   => get_the_title($first_banner_id),
				));
			}
			?>
		</div>
		<?php if ($is_project_banner) : ?>
			<div class="content">
				<div class="wrap hide-scrollbar overflow-auto">
					<?php if (!empty($project_intro_title)) : ?>
						<div class="panel panel-intro flex items-center justify-center w-full">
							<h1 class="title heading-1 font-bold uppercase text-white text-center tracking-[-0.96px]"><?php echo wp_kses_post($project_intro_title); ?></h1>
						</div>
					<?php endif; ?>
					<?php if (!empty($project_main_title) || !empty($project_main_desc) || !empty($project_link['url'])) : ?>
						<div class="panel panel-main flex flex-col items-center justify-center gap-6 w-full">
							<?php if (!empty($project_main_title)) : ?>
								<h2 class="title heading-1 font-bold uppercase text-white text-center tracking-[-0.96px] rem:max-w-[995px]"><?php echo esc_html($project_main_title); ?></h2>
							<?php endif; ?>
							<?php if (!empty($project_main_desc)) : ?>
								<div class="ctn body-2 font-medium text-white text-center rem:max-w-[1073px]"><?php echo wp_kses_post($project_main_desc); ?></div>
							<?php endif; ?>
							<?php if (!empty($project_link['url'])) : ?>
								<a class="btn btn-primary" href="<?php echo esc_url($project_link['url']); ?>"<?php echo !empty($project_link['target']) ? ' target="' . esc_attr($project_link['target']) . '" rel="noopener"' : ''; ?>>
									<span><?php echo esc_html(!empty($project_link['title']) ? $project_link['title'] : __('Tìm hiểu thêm', 'canhcamtheme')); ?></span>
									<div class="icon"></div>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php elseif ($is_about_banner) : ?>
			<?php if (!empty($about_year) || !empty($about_subtitle)) : ?>
				<div class="content">
					<div class="wrap-title">
						<?php if (!empty($about_year)) : ?>
							<div class="year" data-text="<?php echo esc_attr($about_year); ?>"><span class="text"><?php echo esc_html($about_year); ?></span></div>
						<?php endif; ?>
						<?php if (!empty($about_subtitle)) : ?>
							<div class="subtitle"><?php echo esc_html($about_subtitle); ?></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		<?php elseif (!empty($title)) : ?>
			<div class="content">
				<div class="title block-title !font-bold !text-white rem:max-w-[960px]"><?php echo wp_kses_post($title); ?></div>
			</div>
		<?php endif; ?>
	</section>
<?php endif; ?>
