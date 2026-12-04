<?php
/**
 * Global Header Template.
 *
 * @package Canhcam
 */

$header_logo = canhcam_get_option('opt_header_logo');
$body_extra  = function_exists('get_field') ? (string) get_field('add_class_body', get_the_ID()) : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&amp;display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24..48,100..700,0..1,-50..200" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap" rel="stylesheet">

	<?php wp_head(); ?>
	<?php echo canhcam_get_option('field_config_head', ''); ?>
</head>

<body <?php body_class($body_extra); ?>>
	<?php wp_body_open(); ?>
	<header class="header">
		<div class="header-mask" aria-hidden="true"><?php echo canhcam_get_theme_svg('img/header-mask.svg'); ?></div>
		<div class="container-160">
			<div class="header-wrapper">
				<div class="header-logo">
					<a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name')); ?>">
						<?php
						echo get_image_attrachment($header_logo, 'image', array(
							'fallback_url' => THEME_URI . '/img/logo.png',
							'alt'          => get_bloginfo('name'),
						));
						?>
					</a>
				</div>
				<div class="header-right">
					<div class="header-right-inner">
						<div class="wrap-inner flex items-center gap-4">
							<div class="header-language">
								<div class="wpml-ls">
									<ul>
										<?php
										if (function_exists('icl_get_languages')) :
											$languages = icl_get_languages('skip_missing=0');
											if (!empty($languages)) :
												foreach ($languages as $lang) :
													$item_cls = !empty($lang['active']) ? 'wpml-ls-item wpml-ls-current-language' : 'wpml-ls-item';
										?>
													<li class="<?php echo esc_attr($item_cls); ?>">
														<a href="<?php echo esc_url($lang['url']); ?>">
															<span class="wpml-ls-native"><?php echo esc_html(strtoupper($lang['language_code'])); ?></span>
														</a>
													</li>
										<?php
												endforeach;
											endif;
										else :
										?>
											<li class="wpml-ls-item wpml-ls-current-language">
												<a href="<?php echo esc_url(home_url('/')); ?>"><span class="wpml-ls-native"><?php echo esc_html__('VN', 'canhcamtheme'); ?></span></a>
											</li>
											<li class="wpml-ls-item">
												<a href="<?php echo esc_url(home_url('/en/')); ?>"><span class="wpml-ls-native"><?php echo esc_html__('EN', 'canhcamtheme'); ?></span></a>
											</li>
										<?php endif; ?>
									</ul>
								</div>
							</div>
							<div class="header-search" role="button" tabindex="0" aria-label="<?php echo esc_attr__('Tìm kiếm', 'canhcamtheme'); ?>">
								<span class="material-symbols-outlined">search</span>
							</div>
						</div>
						<div class="header-bar" role="button" tabindex="0" aria-label="<?php echo esc_attr__('Menu', 'canhcamtheme'); ?>">
							<span class="material-symbols-outlined">menu</span>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="header-overlay"></div>
		<div class="nav-mobile">
			<div class="header-wrap-head">
				<div class="header-close" role="button" tabindex="0" aria-label="<?php echo esc_attr__('Đóng menu', 'canhcamtheme'); ?>">
					<span class="material-symbols-outlined">close</span>
				</div>
			</div>
			<div class="header-wrap-menu">
				<?php
				wp_nav_menu(array(
					'theme_location' => 'header-menu',
					'menu_class'     => 'menu-mobile',
					'container'      => false,
					'fallback_cb'    => false,
				));
				?>
			</div>
		</div>
	</header>
	<div class="header-search-form">
		<div class="close flex items-center justify-center absolute top-0 right-0 bg-white text-3xl cursor-pointer w-12.5 h-12.5" role="button" tabindex="0" aria-label="<?php echo esc_attr__('Đóng tìm kiếm', 'canhcamtheme'); ?>"><i class="fa-light fa-xmark"></i></div>
		<div class="container">
			<div class="wrap-form-search-product">
				<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="productsearchbox">
					<input type="text" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr__('Tìm kiếm thông tin', 'canhcamtheme'); ?>">
					<button type="submit" aria-label="<?php echo esc_attr__('Tìm kiếm', 'canhcamtheme'); ?>"><i class="fa-light fa-magnifying-glass"></i></button>
				</form>
			</div>
		</div>
	</div>
	<main>
