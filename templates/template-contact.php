<?php
/**
 * Template Name: Trang Liên hệ (Contact)
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/breadcrumb', null, array('class' => 'global-breadcrumb'));
get_template_part('template-parts/contact/section', 'contact');
get_template_part('template-parts/contact/section', 'project-feature');
?>
<div class="default-container-js container"></div>
<?php
get_footer();
