<?php
/**
 * Single Post Template (NewsDetail).
 *
 * @package Canhcam
 */

get_header();

while (have_posts()) :
	the_post();
	get_template_part('modules/common/breadcrumb');
	get_template_part('template-parts/news-detail/section', 'news-detail');
	get_template_part('template-parts/news-detail/section', 'news-detail-2');
endwhile;
?>
<div class="default-container-js container"></div>
<?php
get_footer();
