<?php
/**
 * Template Name: Giới thiệu (About)
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-about'));
get_template_part('modules/common/breadcrumb', null, array('class' => 'global-breadcrumb'));
get_template_part('template-parts/about/section', 'scrollTo-active');
get_template_part('template-parts/about/section', 'about-1');
get_template_part('template-parts/about/section', 'about-2');
get_template_part('template-parts/about/section', 'about-3');
get_template_part('template-parts/about/section', 'about-4');
get_template_part('template-parts/about/section', 'about-5');
get_template_part('template-parts/about/section', 'about-6');

if (function_exists('get_field') && get_field('show_about_7')) {
	$partner_items = canhcam_get_option('opt_partner_items', array());
	if (!empty($partner_items) && is_array($partner_items)) :
		$partner_id = (string) get_field('about_7_section_id');
		$partner_id = $partner_id !== '' ? $partner_id : 'doi-tac';
?>
		<section class="about-7 home-6" id="<?php echo esc_attr($partner_id); ?>">
			<?php get_template_part('template-parts/shared/section', 'partner', array('items' => $partner_items)); ?>
		</section>
<?php
	endif;
}
?>
<div class="default-container-js container"></div>
<?php
get_footer();
