<?php
/**
 * Register Custom Post Types and Taxonomies for Hoan Cau Group.
 *
 * @package Canhcam
 */

add_action('init', function () {
	if (!function_exists('create_post_type') || !function_exists('create_taxonomy')) {
		return;
	}

	// CPT: Dự án (Project)
	create_post_type('project', array(
		'name'               => __('Dự án', 'canhcamtheme'),
		'singular_name'      => __('Dự án', 'canhcamtheme'),
		'slug'               => 'du-an',
		'icon'               => 'dashicons-building',
		'menu_position'      => 6,
		'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
		'taxonomies'         => array('project_cat', 'project_status'),
		'has_archive'        => false,
		'exclude_from_search'=> false,
	));

	create_taxonomy('project_cat', array(
		'name'          => __('Danh mục dự án', 'canhcamtheme'),
		'singular_name' => __('Danh mục dự án', 'canhcamtheme'),
		'object_type'   => array('project'),
		'slug'          => 'danh-muc-du-an',
		'hierarchical'  => true,
	));

	create_taxonomy('project_status', array(
		'name'          => __('Trạng thái dự án', 'canhcamtheme'),
		'singular_name' => __('Trạng thái dự án', 'canhcamtheme'),
		'object_type'   => array('project'),
		'slug'          => 'trang-thai-du-an',
		'hierarchical'  => true,
	));

	// CPT: Lĩnh vực hoạt động (Industry)
	create_post_type('industry', array(
		'name'               => __('Lĩnh vực hoạt động', 'canhcamtheme'),
		'singular_name'      => __('Lĩnh vực', 'canhcamtheme'),
		'slug'               => 'linh-vuc',
		'icon'               => 'dashicons-portfolio',
		'menu_position'      => 7,
		'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
		'taxonomies'         => array('industry_cat'),
		'has_archive'        => false,
		'exclude_from_search'=> false,
	));

	create_taxonomy('industry_cat', array(
		'name'          => __('Danh mục lĩnh vực', 'canhcamtheme'),
		'singular_name' => __('Danh mục lĩnh vực', 'canhcamtheme'),
		'object_type'   => array('industry'),
		'slug'          => 'danh-muc-linh-vuc',
		'hierarchical'  => true,
	));

	// CPT: Tuyển dụng (Recruitment)
	create_post_type('recruitment', array(
		'name'               => __('Tuyển dụng', 'canhcamtheme'),
		'singular_name'      => __('Tin tuyển dụng', 'canhcamtheme'),
		'slug'               => 'tuyen-dung',
		'icon'               => 'dashicons-groups',
		'menu_position'      => 8,
		'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
		'taxonomies'         => array('recruitment_industry', 'recruitment_location'),
		'has_archive'        => false,
		'exclude_from_search'=> false,
	));

	create_taxonomy('recruitment_industry', array(
		'name'          => __('Ngành nghề', 'canhcamtheme'),
		'singular_name' => __('Ngành nghề', 'canhcamtheme'),
		'object_type'   => array('recruitment'),
		'slug'          => 'nganh-nghe',
		'hierarchical'  => true,
	));

	create_taxonomy('recruitment_location', array(
		'name'          => __('Địa điểm', 'canhcamtheme'),
		'singular_name' => __('Địa điểm', 'canhcamtheme'),
		'object_type'   => array('recruitment'),
		'slug'          => 'dia-diem',
		'hierarchical'  => true,
	));
});
