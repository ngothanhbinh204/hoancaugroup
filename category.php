<?php
/**
 * Category Archive Template (NewsList).
 *
 * @package Canhcam
 */

get_header();

get_template_part('modules/common/banner', null, array('banner_class' => 'page-banner-default'));
get_template_part('modules/common/breadcrumb');
get_template_part('template-parts/news-list/section', 'news');
?>
<div class="default-container-js container"></div>
<?php
get_footer();
