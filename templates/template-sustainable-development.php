<?php
/**
 * Template Name: Phát triển bền vững (Sustainable Development)
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-default'));
get_template_part('modules/common/breadcrumb', null, array('class' => 'global-breadcrumb'));
get_template_part('template-parts/sustainable-development/section', 'sustainable-development-1');
get_template_part('template-parts/sustainable-development/section', 'sustainable-development-2');
get_template_part('template-parts/sustainable-development/section', 'sustainable-development-3');
get_template_part('template-parts/sustainable-development/section', 'sustainable-development-4');
get_template_part('template-parts/sustainable-development/section', 'sustainable-development-5');
?>
<div class="default-container-js container"></div>
<?php
get_footer();
