<?php
/**
 * Home Section Navigation (#section-nav).
 *
 * @package Canhcam
 */

$nav_items = array(
	'home-1'  => __('Hoàn cầu group', 'canhcamtheme'),
	'home-2'  => __('Giới thiệu', 'canhcamtheme'),
	'home-3'  => __('Con số nổi bật', 'canhcamtheme'),
	'home-4'  => __('Lĩnh vực hoạt động', 'canhcamtheme'),
	'home-5'  => __('Dự án', 'canhcamtheme'),
	'home-6'  => __('Đối tác', 'canhcamtheme'),
	'home-7'  => __('Tin tức', 'canhcamtheme'),
	'home-8'  => __('Phát triển bền vững', 'canhcamtheme'),
	'lien-he' => __('thông tin liên hệ', 'canhcamtheme'),
);
?>
<nav class="section-nav" id="section-nav" aria-label="<?php echo esc_attr__('Section navigation', 'canhcamtheme'); ?>">
	<div class="nav-inner">
		<div class="line" aria-hidden="true"></div>
		<ul>
			<?php foreach ($nav_items as $anchor => $label) : ?>
				<li>
					<a href="#<?php echo esc_attr($anchor); ?>">
						<span class="label"><?php echo esc_html($label); ?></span>
						<span class="dot" aria-hidden="true"><span class="dot-ring"></span><span class="dot-core"></span></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>
