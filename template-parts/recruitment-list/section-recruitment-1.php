<?php
/**
 * Recruitment List Section 1: Giới thiệu.
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_recruitment_1')) {
	return;
}

$title   = get_field('recruitment_1_title');
$content = get_field('recruitment_1_content');

if (empty($title) && empty($content)) {
	return;
}
?>
<section class="recruitment-1 xl:pt-20">
	<div class="container-160">
		<div class="box-content rem:max-w-[1244px] w-full mx-auto text-center relative z-2">
			<?php if (!empty($title)) : ?>
				<h2 class="block-title mb-5"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>
			<?php if (!empty($content)) : ?>
				<div class="ctn body-1 space-y-7"><?php echo wp_kses_post($content); ?></div>
			<?php endif; ?>
			<div class="line"></div>
		</div>
	</div>
</section>
