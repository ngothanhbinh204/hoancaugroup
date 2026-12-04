<?php
/**
 * Project Detail Section 6: Thư viện (Hình ảnh, Video, Tài liệu, Tiến độ).
 *
 * @package Canhcam
 */

if (!function_exists('get_field') || !get_field('show_project_detail_6')) {
	return;
}

$title    = get_field('project_detail_6_title');
$gallery  = get_field('project_detail_6_gallery');
$videos   = get_field('project_detail_6_videos');
$docs     = get_field('project_detail_6_docs');
$progress = get_field('project_detail_6_progress');

if (empty($gallery) && empty($videos) && empty($docs) && empty($progress)) {
	return;
}

$tabs = array();
if (!empty($gallery)) {
	$tabs[] = array('id' => 'gallery-tab-images', 'label' => __('Hình ảnh', 'canhcamtheme'));
}
if (!empty($videos)) {
	$tabs[] = array('id' => 'gallery-tab-videos', 'label' => __('Video', 'canhcamtheme'));
}
if (!empty($docs)) {
	$tabs[] = array('id' => 'gallery-tab-docs', 'label' => __('Tài liệu', 'canhcamtheme'));
}
if (!empty($progress)) {
	$tabs[] = array('id' => 'gallery-tab-progress', 'label' => __('Tiến độ', 'canhcamtheme'));
}
?>
<section class="project-detail-6 section-py bg-Secondary-bg" data-toggle="tabslet">
	<div class="container-160">
		<div class="wrap-heading mb-base text-center">
			<?php if (!empty($title)) : ?>
				<h2 class="block-title text-center mb-base"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>
			<div class="nav-primary style-secondary">
				<ul>
					<?php foreach ($tabs as $idx => $tab) : ?>
						<li<?php echo $idx === 0 ? ' class="active"' : ''; ?>>
							<a href="#<?php echo esc_attr($tab['id']); ?>"><?php echo esc_html($tab['label']); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<?php $first_active = true; ?>

		<?php if (!empty($gallery) && is_array($gallery)) :
			$chunks = array_chunk($gallery, 3);
		?>
			<div class="tabslet-content<?php echo $first_active ? ' active' : ''; ?>" id="gallery-tab-images">
				<div class="wrapper grid grid-cols-2 gap-8" data-project-gallery>
					<?php foreach ($chunks as $chunk) : ?>
						<div class="column gallery-item flex flex-col gap-8">
							<?php if (!empty($chunk[0])) : ?>
								<div class="wrap-img-top">
									<div class="img">
										<span class="img-ratio ratio:pt-[523_784]">
											<?php echo get_image_attrachment($chunk[0], 'image', array('alt' => get_the_title())); ?>
										</span>
									</div>
								</div>
							<?php endif; ?>
							<?php if (count($chunk) > 1) : ?>
								<div class="wrap-img-bottom">
									<?php foreach (array_slice($chunk, 1) as $sub_img) : ?>
										<div class="img">
											<span class="img-ratio ratio:pt-[251_376]">
												<?php echo get_image_attrachment($sub_img, 'image', array('alt' => get_the_title())); ?>
											</span>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="button-more flex-center mt-base" data-load-more-gallery>
					<a class="btn btn-primary style-icon-down" href="#">
						<span><?php echo esc_html__('Xem thêm', 'canhcamtheme'); ?></span>
						<div class="icon"></div>
					</a>
				</div>
			</div>
			<?php $first_active = false; ?>
		<?php endif; ?>

		<?php if (!empty($videos) && is_array($videos)) : ?>
			<div class="tabslet-content<?php echo $first_active ? ' active' : ''; ?>" id="gallery-tab-videos">
				<div class="grid md:grid-cols-3 grid-cols-1 gap-8">
					<?php foreach ($videos as $vid) :
						$v_img   = !empty($vid['item_image']) ? $vid['item_image'] : '';
						$v_title = !empty($vid['item_title']) ? $vid['item_title'] : '';
						$v_url   = !empty($vid['item_url']) ? $vid['item_url'] : '#';
					?>
						<div class="item">
							<a class="img-ratio ratio:pt-[339_512] rounded-3 block" href="<?php echo esc_url($v_url); ?>" data-fancybox>
								<?php if (!empty($v_img)) : ?>
									<?php echo get_image_attrachment($v_img, 'image', array('alt' => $v_title)); ?>
								<?php endif; ?>
							</a>
							<?php if ($v_title !== '') : ?>
								<h3 class="heading-6 font-semibold mt-3"><?php echo esc_html($v_title); ?></h3>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php $first_active = false; ?>
		<?php endif; ?>

		<?php if (!empty($docs) && is_array($docs)) : ?>
			<div class="tabslet-content<?php echo $first_active ? ' active' : ''; ?>" id="gallery-tab-docs">
				<div class="grid md:grid-cols-2 grid-cols-1 gap-6">
					<?php foreach ($docs as $doc) :
						$d_title = !empty($doc['item_title']) ? $doc['item_title'] : '';
						$d_file  = !empty($doc['item_file']) ? $doc['item_file'] : array();
						if (empty($d_file['url'])) {
							continue;
						}
					?>
						<a class="flex items-center justify-between p-5 bg-white rounded-3 border border-Utility-gray-200 hover:border-Primary-1" href="<?php echo esc_url($d_file['url']); ?>" download target="_blank" rel="noopener">
							<span class="heading-6 font-semibold"><?php echo esc_html($d_title !== '' ? $d_title : $d_file['filename']); ?></span>
							<span class="material-symbols-outlined text-Primary-1">download</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php $first_active = false; ?>
		<?php endif; ?>

		<?php if (!empty($progress) && is_array($progress)) : ?>
			<div class="tabslet-content<?php echo $first_active ? ' active' : ''; ?>" id="gallery-tab-progress">
				<div class="grid md:grid-cols-3 grid-cols-1 gap-8">
					<?php foreach ($progress as $p_img) : ?>
						<div class="img">
							<span class="img-ratio ratio:pt-[339_512] rounded-3">
								<?php echo get_image_attrachment($p_img, 'image', array('alt' => get_the_title())); ?>
							</span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
