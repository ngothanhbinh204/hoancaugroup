<?php
/**
 * Recruitment Detail Section: Chi tiết vị trí + Popup CF7 + Vị trí khác.
 *
 * @package Canhcam
 */

$post_id    = get_the_ID();
$permalink  = get_permalink($post_id);
$title      = get_the_title($post_id);
$share_url  = rawurlencode($permalink);
$share_text = rawurlencode($title);

$sections      = function_exists('get_field') ? get_field('recruitment_sections', $post_id) : array();
$infos         = function_exists('get_field') ? get_field('recruitment_infos', $post_id) : array();
$cf7_shortcode = function_exists('get_field') ? (string) get_field('recruitment_cf7_shortcode', $post_id) : '';
if ($cf7_shortcode === '') {
	$cf7_shortcode = (string) canhcam_get_option('opt_recruitment_cf7_shortcode', '');
}
$form_file = function_exists('get_field') ? get_field('recruitment_form_file', $post_id) : array();
if (empty($form_file['url'])) {
	$form_file = canhcam_get_option('opt_recruitment_form_file', array());
}

$other_jobs = new WP_Query(array(
	'post_type'              => 'recruitment',
	'post_status'            => 'publish',
	'posts_per_page'         => 4,
	'post__not_in'           => array($post_id),
	'orderby'                => 'date',
	'order'                  => 'DESC',
	'no_found_rows'          => true,
	'ignore_sticky_posts'    => true,
	'update_post_meta_cache' => false,
	'update_post_term_cache' => false,
));
?>
<section class="recruitment-detail section-py">
	<div class="container-160">
		<h1 class="title-job title-36 font-bold text-Primary-1 tracking-[-0.72px] mb-4"><?php echo esc_html($title); ?></h1>
		<div class="wrapper flex items-center justify-between pb-10 border-b border-b-Utility-gray-300 mb-base">
			<time class="body-3" datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html(get_the_date('d/m/Y', $post_id)); ?></time>
			<ul class="social-list">
				<li>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr($share_url); ?>" target="_blank" rel="noopener" aria-label="Facebook">
						<i class="fa-brands fa-facebook-f"></i>
					</a>
				</li>
				<li>
					<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr($share_url); ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
						<i class="fa-brands fa-linkedin-in"></i>
					</a>
				</li>
				<li>
					<a href="https://twitter.com/intent/tweet?url=<?php echo esc_attr($share_url); ?>&amp;text=<?php echo esc_attr($share_text); ?>" target="_blank" rel="noopener" aria-label="X">
						<i class="fa-brands fa-x-twitter"></i>
					</a>
				</li>
				<li>
					<a href="mailto:?subject=<?php echo esc_attr($share_text); ?>&amp;body=<?php echo esc_attr($share_url); ?>" aria-label="Email">
						<i class="fa-solid fa-envelope"></i>
					</a>
				</li>
			</ul>
		</div>

		<div class="wrapper-main grid grid-cols-12 gap-base">
			<div class="col-left lg:col-span-8 col-span-full">
				<div class="wrap-inner flex flex-col gap-base">
					<?php if (!empty($sections) && is_array($sections)) : ?>
						<?php foreach ($sections as $sec) :
							$stitle   = !empty($sec['item_title']) ? $sec['item_title'] : '';
							$scontent = !empty($sec['item_content']) ? $sec['item_content'] : '';
							if ($stitle === '' && $scontent === '') {
								continue;
							}
						?>
							<div class="box-recruitment">
								<?php if ($stitle !== '') : ?>
									<h3 class="title heading-4 text-Primary-2 font-bold mb-6 uppercase"><?php echo esc_html($stitle); ?></h3>
								<?php endif; ?>
								<?php if ($scontent !== '') : ?>
									<div class="format-content body-1"><?php echo wp_kses_post($scontent); ?></div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="box-recruitment">
							<div class="format-content body-1"><?php the_content(); ?></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="col-right lg:col-span-4 col-span-full">
				<div class="box-infomation bg-Secondary-bg xl:p-8 p-4 flex flex-col gap-6">
					<div class="title heading-3 font-bold text-Primary-1"><?php echo esc_html__('Thông tin cơ bản', 'canhcamtheme'); ?></div>
					<?php if (!empty($infos) && is_array($infos)) : ?>
						<div class="wrap-infos flex flex-col gap-3">
							<?php foreach ($infos as $info) :
								$icon_img  = !empty($info['item_icon']) ? $info['item_icon'] : '';
								$icon_name = !empty($info['item_icon_name']) ? $info['item_icon_name'] : 'person';
								$ilabel    = !empty($info['item_label']) ? $info['item_label'] : '';
								$ivalue    = !empty($info['item_value']) ? $info['item_value'] : '';
							?>
								<div class="item flex gap-3 border-b border-b-Utility-gray-200 pb-3 last:border-none">
									<div class="icon rem:w-[25px] rem:h-[25px] flex-shrink-0 flex-center text-Primary-1">
										<?php if (!empty($icon_img)) : ?>
											<?php echo get_image_attrachment($icon_img, 'image', array('alt' => $ilabel)); ?>
										<?php else : ?>
											<i class="material-symbols-outlined-500 heading-3"><?php echo esc_html($icon_name); ?></i>
										<?php endif; ?>
									</div>
									<div class="detail body-1">
										<?php if ($ilabel !== '') : ?>
											<div class="title font-semibold mb-1"><?php echo esc_html($ilabel); ?></div>
										<?php endif; ?>
										<?php if ($ivalue !== '') : ?>
											<div class="sub-title"><?php echo esc_html($ivalue); ?></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="wrap-btn flex flex-col gap-4">
						<?php if ($cf7_shortcode !== '') : ?>
							<a class="btn btn-primary w-full" href="#popup-recruitment" data-fancybox>
								<span><?php echo esc_html__('ỨNG TUYỂN NGAY', 'canhcamtheme'); ?></span>
								<div class="icon"></div>
							</a>
						<?php endif; ?>
						<?php if (!empty($form_file['url'])) : ?>
							<a class="btn btn-primary style-primary-2 w-full" href="<?php echo esc_url($form_file['url']); ?>" download target="_blank" rel="noopener">
								<span><?php echo esc_html__('TẢI FORM THÔNG TIN ỨNG TUYỂN', 'canhcamtheme'); ?></span>
								<div class="icon"></div>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<?php if ($other_jobs->have_posts()) : ?>
					<div class="box-other-job mt-base">
						<h2 class="title title-30 font-semibold tracking-[-0.6px] mb-5"><?php echo esc_html__('VỊ TRÍ ỨNG TUYỂN KHÁC', 'canhcamtheme'); ?></h2>
						<div class="wrap-jobs">
							<?php
							while ($other_jobs->have_posts()) :
								$other_jobs->the_post();
								$oid = get_the_ID();
							?>
								<div class="job-item py-4 border-b border-b-Utility-gray-200">
									<h3 class="title-job heading-5 font-semibold mb-4">
										<a href="<?php echo esc_url(get_permalink($oid)); ?>"><?php echo esc_html(get_the_title($oid)); ?></a>
									</h3>
									<div class="wrap-info flex items-center gap-2 body-1">
										<div class="label font-bold text-Utility-gray-700"><?php echo esc_html__('Ngày đăng tuyển:', 'canhcamtheme'); ?></div>
										<time class="text-Primary-1" datetime="<?php echo esc_attr(get_the_date('c', $oid)); ?>"><?php echo esc_html(get_the_date('d/m/Y', $oid)); ?></time>
									</div>
								</div>
							<?php
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php if ($cf7_shortcode !== '') : ?>
	<div id="popup-recruitment" style="display: none;" data-fancybox-modal>
		<div class="popup-content w-full relative z-50">
			<div class="wrap-heading text-center mb-6">
				<h2 class="title heading-2 font-bold text-Utility-gray-950 tracking-[-0.72px] mb-4"><?php echo esc_html($title); ?></h2>
				<div class="ctn body-1 text-Utility-gray-950">
					<div><?php echo esc_html__('Chúng tôi sẽ liên hệ bạn trong thời gian sớm nhất', 'canhcamtheme'); ?></div>
				</div>
			</div>
			<?php echo canhcam_render_cf7_shortcode($cf7_shortcode, 'recruitment-apply-form'); ?>
		</div>
	</div>
<?php endif; ?>
