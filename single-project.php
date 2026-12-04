<?php
/**
 * Single Template: Dự án (CPT project).
 *
 * @package Canhcam
 */

get_header();

while (have_posts()) :
	the_post();
	get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-default'));
	get_template_part('modules/common/breadcrumb');
	get_template_part('template-parts/project-detail/section', 'project-detail-1');
	get_template_part('template-parts/project-detail/section', 'project-detail-2');
	get_template_part('template-parts/project-detail/section', 'project-detail-3');
	get_template_part('template-parts/project-detail/section', 'project-detail-4');
	get_template_part('template-parts/project-detail/section', 'project-detail-5');
	get_template_part('template-parts/project-detail/section', 'project-detail-6');
	get_template_part('template-parts/project-detail/section', 'project-detail-7');
endwhile;
?>
<div class="default-container-js container"></div>
<?php
get_footer();
