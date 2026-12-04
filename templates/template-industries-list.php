<?php
/**
 * Template Name: Lĩnh vực hoạt động (Industries List)
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-main'));
get_template_part('modules/common/breadcrumb');
get_template_part('template-parts/industries-list/section', 'industries-1');
?>
<div class="default-container-js container"></div>
<?php
get_footer();
