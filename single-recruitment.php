<?php
/**
 * Single Template: Tuyển dụng (CPT recruitment).
 *
 * @package Canhcam
 */

get_header();

while (have_posts()) :
	the_post();
	get_template_part('modules/common/breadcrumb');
	get_template_part('template-parts/recruitment-detail/section', 'recruitment-detail');
endwhile;
?>
<div class="default-container-js container"></div>
<?php
get_footer();
