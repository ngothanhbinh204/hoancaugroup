<?php

function empty_content($str)
{
	return trim(str_replace('&nbsp;', '', strip_tags($str, '<img>'))) == '';
}

/**
 * Safely retrieve an ACF Theme Option value.
 *
 * @param string $key     ACF field name.
 * @param mixed  $default Fallback value when empty.
 * @return mixed
 */
function canhcam_get_option($key, $default = null)
{
	if (!function_exists('get_field')) {
		return $default;
	}
	$value = get_field($key, 'option');
	return ($value !== null && $value !== '' && $value !== false) ? $value : $default;
}

/**
 * Read an inline SVG file from the theme directory safely.
 *
 * @param string $rel_path Relative path inside theme (e.g. 'img/header-mask.svg').
 * @param string $class    Optional CSS class to inject on root <svg>.
 * @return string
 */
function canhcam_get_theme_svg($rel_path, $class = '')
{
	$rel_path = ltrim((string) $rel_path, '/');
	$full_path = realpath(get_template_directory() . '/' . $rel_path);
	$theme_root = realpath(get_template_directory());

	if (!$full_path || !$theme_root || strpos($full_path, $theme_root) !== 0 || !is_file($full_path)) {
		return '';
	}

	$svg = file_get_contents($full_path);
	if ($svg === false) {
		return '';
	}

	if ($class !== '') {
		$escaped_class = esc_attr($class);
		if (preg_match('/<svg\b[^>]*\bclass=["\']([^"\']*)["\']/i', $svg)) {
			$svg = preg_replace('/(<svg\b[^>]*\bclass=["\'])([^"\']*)(["\'])/i', '$1$2 ' . $escaped_class . '$3', $svg, 1);
		} else {
			$svg = preg_replace('/<svg\b/i', '<svg class="' . $escaped_class . '"', $svg, 1);
		}
	}

	return $svg;
}

/**
 * Render a Contact Form 7 shortcode while preserving the mockup <form> CSS class.
 *
 * @param string $shortcode  CF7 shortcode or form ID.
 * @param string $form_class CSS class(es) from HTML mockup to append to <form>.
 * @return string
 */
function canhcam_render_cf7_shortcode($shortcode, $form_class = '')
{
	if (empty($shortcode)) {
		return '';
	}

	$form_class = trim((string) $form_class);
	if (is_numeric($shortcode)) {
		$shortcode = '[contact-form-7 id="' . absint($shortcode) . '"]';
	}

	$filter_cb = null;
	if ($form_class !== '') {
		$filter_cb = function ($class) use ($form_class) {
			return trim($class . ' ' . $form_class);
		};
		add_filter('wpcf7_form_class_attr', $filter_cb);
	}

	$output = do_shortcode($shortcode);

	if ($filter_cb !== null) {
		remove_filter('wpcf7_form_class_attr', $filter_cb);
		if (strpos($output, $form_class) === false && preg_match('/<form\b/i', $output)) {
			$output = preg_replace('/(<form\b[^>]*\bclass=["\'])([^"\']*)(["\'])/i', '$1$2 ' . esc_attr($form_class) . '$3', $output, 1);
		}
	}

	return $output;
}

/**
 * Contact Form 7 adds acceptance wrappers around the contact page's checkbox.
 */
add_action('wp_enqueue_scripts', function () {
	if (is_page_template('templates/template-contact.php')) {
		wp_enqueue_style('canhcam-contact-form', get_template_directory_uri() . '/styles/contact-form.css', array(), filemtime(get_template_directory() . '/styles/contact-form.css'));
	}
}, 30);

/**
 * Dynamically populate Contact Form 7 select[name="project-interest"] with published projects.
 *
 * @param array $tag CF7 form tag array.
 * @return array
 */
add_filter('wpcf7_form_tag', function ($tag) {
	if (!is_array($tag) || empty($tag['name']) || $tag['name'] !== 'project-interest') {
		return $tag;
	}

	$project_ids = get_posts(array(
		'post_type'              => 'project',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'orderby'                => 'menu_order title',
		'order'                  => 'ASC',
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'ignore_sticky_posts'    => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	));

	if (empty($project_ids)) {
		return $tag;
	}

	$has_first_as_label = in_array('first_as_label', (array) $tag['options'], true);
	$placeholder_label  = ($has_first_as_label && !empty($tag['values'][0])) ? $tag['values'][0] : __('Chọn dự án', 'canhcamtheme');

	$values = array();
	$labels = array();
	if ($has_first_as_label) {
		$values[] = '';
		$labels[] = $placeholder_label;
	}

	foreach ($project_ids as $pid) {
		$title    = get_the_title($pid);
		$values[] = $title;
		$labels[] = $title;
	}

	$tag['values']     = $values;
	$tag['labels']     = $labels;
	$tag['raw_values'] = $values;

	return $tag;
}, 10, 1);

/**
 * Restrict front-end search to all public post types except banner and page.
 *
 * @param WP_Query $query Main query instance.
 * @return void
 */
add_action('pre_get_posts', function ($query) {
	if (!is_admin() && $query->is_main_query() && $query->is_search()) {
		$query->set('post_type', array('post', 'project', 'industry', 'recruitment'));
	}
});



/**
 * Lấy danh sách ngôn ngữ WPML đã chuẩn hóa (EN / VN)
 *
 * @param string $args Tham số truyền vào icl_get_languages
 * @return array Danh sách ngôn ngữ với các key: code, label, flag, url, active, native_name
 */
if (!function_exists('canhcam_get_languages')) {
	function canhcam_get_languages($args = 'skip_missing=0&orderby=code') {
		$result = array();

		if (function_exists('icl_get_languages')) {
			$languages = icl_get_languages($args);

			if (!empty($languages)) {
				foreach ($languages as $lang) {
					$raw_code = strtolower($lang['language_code'] ?? $lang['code'] ?? '');

					// Chuẩn hóa tên hiển thị & đường dẫn cờ
					if (strpos($raw_code, 'en') === 0) {
						$label = 'EN';
						$flag  = get_template_directory_uri() . '/img/EN.png';
					} elseif ($raw_code === 'vi' || strpos($raw_code, 'vn') !== false) {
						$label = 'VN';
						$flag  = get_template_directory_uri() . '/img/VN.png';
					} else {
						$label = strtoupper(!empty($lang['display_code']) ? $lang['display_code'] : $raw_code);
						$flag  = $lang['country_flag_url'] ?? '';
					}

					$result[] = array(
						'code'        => $raw_code,
						'label'       => $label,
						'flag'        => $flag,
						'url'         => $lang['url'] ?? home_url('/'),
						'active'      => !empty($lang['active']),
						'native_name' => $lang['native_name'] ?? $label,
					);
				}
			}
		} else {
			$result = array(
				array(
					'code'        => 'vi',
					'label'       => __('VN', 'canhcamtheme'),
					'flag'        => get_template_directory_uri() . '/img/VN.png',
					'url'         => home_url('/'),
					'active'      => true,
					'native_name' => 'Tiếng Việt',
				),
				array(
					'code'        => 'en',
					'label'       => __('EN', 'canhcamtheme'),
					'flag'        => get_template_directory_uri() . '/img/EN.png',
					'url'         => home_url('/en/'),
					'active'      => false,
					'native_name' => 'English',
				),
			);
		}

		return $result;
	}
}

?>