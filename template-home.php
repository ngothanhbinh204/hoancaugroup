<?php
/**
 * Template Name: Trang chủ (Home)
 *
 * @package Canhcam
 */

get_header();

get_template_part('template-parts/home/section', 'nav');
get_template_part('modules/common/banner', null, array('force_type' => 'home_slide'));
get_template_part('template-parts/home/section', 'home-2');
get_template_part('template-parts/home/section', 'home-3');
get_template_part('template-parts/home/section', 'home-4');
get_template_part('template-parts/home/section', 'home-5');

if (function_exists('get_field') && get_field('show_home_6')) :
	$partner_items = canhcam_get_option('opt_partner_items', array());
	if (!empty($partner_items) && is_array($partner_items)) :
?>
		<section class="home-6" id="home-6">
			<?php get_template_part('template-parts/shared/section', 'partner', array('items' => $partner_items)); ?>
		</section>
<?php
	endif;
endif;

get_template_part('template-parts/home/section', 'home-7');
get_template_part('template-parts/home/section', 'home-8');
?>
<div class="default-container-js container"></div>
<?php
get_footer();
