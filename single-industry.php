<?php
/**
 * Single Template: Lĩnh vực hoạt động (CPT industry).
 *
 * @package Canhcam
 */

get_header();

while (have_posts()) :
	the_post();
	get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-main'));
	get_template_part('modules/common/breadcrumb');
	get_template_part('template-parts/industries-detail/section', 'industries-detail-1');
	get_template_part('template-parts/industries-detail/section', 'industries-detail-2');
endwhile;
?>
<div class="default-container-js container"></div>
<?php
get_footer();
