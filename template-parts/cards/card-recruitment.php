<?php
/**
 * Atomic Card: Recruitment Table Row.
 *
 * @package Canhcam
 */

$args = wp_parse_args(
	isset($args) && is_array($args) ? $args : array(),
	array(
		'post_id'     => get_the_ID(),
		'index'       => 1,
		'apply_label' => __('Ứng tuyển ngay', 'canhcamtheme'),
	)
);

$post_id = absint($args['post_id']);
if (!$post_id) {
	return;
}

$permalink      = get_permalink($post_id);
$title          = get_the_title($post_id);
$stt            = str_pad((string) absint($args['index']), 2, '0', STR_PAD_LEFT);
$industry_terms = get_the_terms($post_id, 'recruitment_industry');
$location_terms = get_the_terms($post_id, 'recruitment_location');
$industry_name  = (!empty($industry_terms) && !is_wp_error($industry_terms)) ? implode(', ', wp_list_pluck($industry_terms, 'name')) : '';
$location_name  = (!empty($location_terms) && !is_wp_error($location_terms)) ? implode(', ', wp_list_pluck($location_terms, 'name')) : '';
$posted_date    = get_the_date('d/m/Y', $post_id);
?>
<tr>
	<td class="col-stt"><?php echo esc_html($stt); ?></td>
	<td class="col-role"><a class="recruitment-link" href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a></td>
	<td class="col-industry"><?php echo esc_html($industry_name); ?></td>
	<td class="col-location"><?php echo esc_html($location_name); ?></td>
	<td class="col-date"><?php echo esc_html($posted_date); ?></td>
	<td class="col-action">
		<a class="apply" href="<?php echo esc_url($permalink); ?>">
			<span><?php echo esc_html($args['apply_label']); ?></span>
			<i class="material-symbols-outlined-500">chevron_right</i>
		</a>
	</td>
</tr>
