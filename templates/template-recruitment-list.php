<?php
/**
 * Template Name: Tuyển dụng (Recruitment List)
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-default'));
get_template_part('modules/common/breadcrumb');
get_template_part('template-parts/recruitment-list/section', 'recruitment-1');
get_template_part('template-parts/recruitment-list/section', 'recruitment-2');
get_template_part('template-parts/recruitment-list/section', 'recruitment-3');
get_template_part('template-parts/recruitment-list/section', 'recruitment-job');
?>
<div class="default-container-js container"></div>
<?php
get_footer();
