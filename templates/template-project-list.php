<?php
/**
 * Template Name: Danh sách Dự án (Project List)
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-project'));
get_template_part('template-parts/project-list/section', 'project-1');
get_template_part('template-parts/project-list/section', 'project-2');
get_template_part('template-parts/project-list/section', 'project-3');

if (function_exists('get_field') && get_field('show_project_list_partner')) {
	$partner_items = canhcam_get_option('opt_partner_items', array());
	if (!empty($partner_items) && is_array($partner_items)) :
?>
		<section class="home-6 bg-[#FFF9EE] relative overflow-hidden">
			<?php get_template_part('template-parts/shared/section', 'partner', array('items' => $partner_items)); ?>
		</section>
<?php
	endif;
}
?>
<div class="default-container-js container"></div>
<?php
get_footer();
