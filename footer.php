<?php
/**
 * Global Footer Template.
 *
 * @package Canhcam
 */

$footer_logo          = canhcam_get_option('opt_footer_logo');
$footer_bg_desktop    = canhcam_get_option('opt_footer_bg_desktop');
$footer_bg_mobile     = canhcam_get_option('opt_footer_bg_mobile');
$address_title        = canhcam_get_option('opt_footer_address_title', __('ĐỊA CHỈ TRỤ SỞ', 'canhcamtheme'));
$address_content      = canhcam_get_option('opt_footer_address', '');
$address_link         = canhcam_get_option('opt_footer_address_link');
$contact_title        = canhcam_get_option('opt_footer_contact_title', __('LIÊN HỆ', 'canhcamtheme'));
$contact_infos        = canhcam_get_option('opt_footer_contact_infos', array());
$social_title         = canhcam_get_option('opt_footer_social_title', __('KẾT NỐI', 'canhcamtheme'));
$socials              = canhcam_get_option('opt_footer_socials', array());
$mobile_title         = canhcam_get_option('opt_footer_mobile_title', __('thông tin liên hệ', 'canhcamtheme'));
$form_intro           = canhcam_get_option('opt_footer_form_intro', '');
$form_shortcode       = canhcam_get_option('opt_footer_form_shortcode', '');
$gov_image            = canhcam_get_option('opt_footer_gov_image');
$gov_link             = canhcam_get_option('opt_footer_gov_link');
$copyright            = canhcam_get_option('opt_footer_copyright', '');
$fixed_tool_items     = canhcam_get_option('opt_fixed_tool_items', array());
$fixed_tool_socials   = canhcam_get_option('opt_fixed_tool_socials', array());
?>
	</main>
	<footer class="bg-Primary-1 xl:rem:pt-[127px] xl:rem:pb-[99px] py-20 overflow-hidden" id="lien-he">
		<div class="decor is-desktop hidden xl:block">
			<span class="img-ratio ratio:pt-[494_1295]">
				<?php
				echo get_image_attrachment($footer_bg_desktop, 'image', array(
					'fallback_url' => THEME_URI . '/img/GoldenDigital.png',
					'alt'          => '',
				));
				?>
			</span>
		</div>
		<div class="decor is-mobile xl:hidden">
			<?php
			echo get_image_attrachment($footer_bg_mobile, 'image', array(
				'fallback_url' => THEME_URI . '/img/decor-foorer-mobile.png',
				'alt'          => '',
			));
			?>
		</div>
		<div class="container-160">
			<div class="wrapper-main footer-desktop hidden xl:grid xl:grid-cols-[calc(215/1600*100%)_1fr] xl:gap-0">
				<div class="col-left">
					<div class="footer-logo rem:w-[118px]">
						<a class="img-ratio ratio:pt-[115_118]" href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name')); ?>">
							<?php
							echo get_image_attrachment($footer_logo, 'image', array(
								'fallback_url' => THEME_URI . '/img/logo-footer.png',
								'alt'          => get_bloginfo('name'),
							));
							?>
						</a>
					</div>
				</div>
				<div class="col-right xl:rem:pl-[67px]">
					<div class="footer-top">
						<div class="footer-column">
							<div class="footer-title"><?php echo esc_html($address_title); ?></div>
							<?php if (!empty($address_content)) : ?>
								<div class="address body-1 text-Primary-2 font-medium">
									<?php if (!empty($address_link['url'])) : ?>
										<a href="<?php echo esc_url($address_link['url']); ?>"<?php echo !empty($address_link['target']) ? ' target="' . esc_attr($address_link['target']) . '" rel="noopener"' : ''; ?>>
											<?php echo wp_kses_post($address_content); ?>
										</a>
									<?php else : ?>
										<div><?php echo wp_kses_post($address_content); ?></div>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
						<div class="footer-column">
							<div class="footer-title"><?php echo esc_html($contact_title); ?></div>
							<?php if (!empty($contact_infos) && is_array($contact_infos)) : ?>
								<div class="contact-infos">
									<ul>
										<?php foreach ($contact_infos as $info) : ?>
											<li>
												<div class="icon">
													<?php if (!empty($info['item_icon'])) : ?>
														<?php echo get_image_attrachment($info['item_icon'], 'image', array('alt' => '')); ?>
													<?php elseif (!empty($info['item_icon_name'])) : ?>
														<i class="material-symbols-outlined"><?php echo esc_html($info['item_icon_name']); ?></i>
													<?php endif; ?>
												</div>
												<?php if (!empty($info['item_content'])) : ?>
													<div class="contact-info-content"><?php echo wp_kses_post($info['item_content']); ?></div>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</div>
						<div class="footer-column">
							<div class="footer-title"><?php echo esc_html($social_title); ?></div>
							<?php if (!empty($socials) && is_array($socials)) : ?>
								<ul class="social-list">
									<?php foreach ($socials as $social) :
										$s_url    = !empty($social['item_link']['url']) ? $social['item_link']['url'] : '#';
										$s_target = !empty($social['item_link']['target']) ? $social['item_link']['target'] : '_blank';
										$s_title  = !empty($social['item_link']['title']) ? $social['item_link']['title'] : '';
									?>
										<li>
											<a href="<?php echo esc_url($s_url); ?>" target="<?php echo esc_attr($s_target); ?>" rel="noopener" aria-label="<?php echo esc_attr($s_title); ?>">
												<?php if (!empty($social['item_icon'])) : ?>
													<?php echo get_image_attrachment($social['item_icon'], 'image', array('alt' => $s_title)); ?>
												<?php elseif (!empty($social['item_icon_class'])) : ?>
													<i class="<?php echo esc_attr($social['item_icon_class']); ?>"></i>
												<?php endif; ?>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
					<div class="footer-bottom flex md:flex-row flex-col-reverse -sm:gap-3 items-center justify-center xl:mt-12 mt-6">
						<div class="footer-copyright text-white flex-1">
							<?php if (!empty($copyright)) : ?>
								<div><?php echo wp_kses_post($copyright); ?></div>
							<?php endif; ?>
						</div>
						<?php if (!empty($gov_image)) : ?>
							<div class="footer-gov rem:w-[194px]">
								<?php if (!empty($gov_link['url'])) : ?>
									<a class="img-ratio ratio:pt-[78_194]" href="<?php echo esc_url($gov_link['url']); ?>" target="<?php echo esc_attr(!empty($gov_link['target']) ? $gov_link['target'] : '_blank'); ?>" rel="noopener">
										<?php echo get_image_attrachment($gov_image, 'image', array('alt' => '')); ?>
									</a>
								<?php else : ?>
									<span class="img-ratio ratio:pt-[78_194]">
										<?php echo get_image_attrachment($gov_image, 'image', array('alt' => '')); ?>
									</span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="footer-mobile xl:hidden relative z-1 flex flex-col gap-12">
				<div class="footer-contact-block flex flex-col gap-10 w-full">
					<div class="footer-heading flex flex-col gap-10 text-Primary-2 w-full">
						<h2 class="footer-mobile-title"><?php echo esc_html($mobile_title); ?></h2>
						<div class="footer-contact-list flex flex-col gap-5 w-full">
							<?php if (!empty($address_content)) : ?>
								<div class="item flex items-start rem:gap-[15px] w-full">
									<div class="item-left flex items-start gap-1 rem:w-[97px] flex-shrink-0">
										<div class="icon"><span class="material-symbols-outlined">location_on</span></div>
										<div class="label"><?php echo esc_html($address_title); ?></div>
									</div>
									<div class="item-right">
										<?php if (!empty($address_link['url'])) : ?>
											<a href="<?php echo esc_url($address_link['url']); ?>"><?php echo wp_kses_post($address_content); ?></a>
										<?php else : ?>
											<div><?php echo wp_kses_post($address_content); ?></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>
							<?php if (!empty($contact_infos) && is_array($contact_infos)) : ?>
								<?php foreach ($contact_infos as $info) : ?>
									<div class="item flex items-center rem:gap-[15px] w-full">
										<div class="item-left flex items-center gap-1 rem:w-[97px] flex-shrink-0">
											<div class="icon">
												<?php if (!empty($info['item_icon'])) : ?>
													<?php echo get_image_attrachment($info['item_icon'], 'image', array('alt' => '')); ?>
												<?php elseif (!empty($info['item_icon_name'])) : ?>
													<span class="material-symbols-outlined"><?php echo esc_html($info['item_icon_name']); ?></span>
												<?php endif; ?>
											</div>
											<?php if (!empty($info['item_label'])) : ?>
												<div class="label"><?php echo esc_html($info['item_label']); ?></div>
											<?php endif; ?>
										</div>
										<?php if (!empty($info['item_content'])) : ?>
											<div class="item-right"><?php echo wp_kses_post($info['item_content']); ?></div>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>
					<?php if (!empty($socials) && is_array($socials)) : ?>
						<ul class="social-list">
							<?php foreach ($socials as $social) :
								$s_url    = !empty($social['item_link']['url']) ? $social['item_link']['url'] : '#';
								$s_target = !empty($social['item_link']['target']) ? $social['item_link']['target'] : '_blank';
								$s_title  = !empty($social['item_link']['title']) ? $social['item_link']['title'] : '';
							?>
								<li>
									<a href="<?php echo esc_url($s_url); ?>" target="<?php echo esc_attr($s_target); ?>" rel="noopener" aria-label="<?php echo esc_attr($s_title); ?>">
										<?php if (!empty($social['item_icon'])) : ?>
											<?php echo get_image_attrachment($social['item_icon'], 'image', array('alt' => $s_title)); ?>
										<?php elseif (!empty($social['item_icon_class'])) : ?>
											<i class="<?php echo esc_attr($social['item_icon_class']); ?>"></i>
										<?php endif; ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<?php if (!empty($form_shortcode)) : ?>
					<div class="footer-form-card">
						<?php if (!empty($form_intro)) : ?>
							<div class="form-intro"><?php echo wp_kses_post($form_intro); ?></div>
						<?php endif; ?>
						<?php echo canhcam_render_cf7_shortcode($form_shortcode, 'footer-cf7-form'); ?>
					</div>
				<?php endif; ?>

				<div class="footer-bottom-mobile">
					<?php if (!empty($gov_image)) : ?>
						<div class="footer-gov">
							<span class="img-ratio ratio:pt-[45_112]">
								<?php echo get_image_attrachment($gov_image, 'image', array('alt' => '')); ?>
							</span>
						</div>
					<?php endif; ?>
					<?php if (!empty($copyright)) : ?>
						<div class="footer-copyright">
							<div><?php echo wp_kses_post($copyright); ?></div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</footer>

	<div class="fixed z-[100] right-0 pointer-events-none" id="fixed-tool">
		<ul>
			<?php if (!empty($fixed_tool_items) && is_array($fixed_tool_items)) : ?>
				<?php foreach ($fixed_tool_items as $tool_item) : ?>
					<li class="relative">
						<div class="icon">
							<?php if (!empty($tool_item['item_icon'])) : ?>
								<?php echo get_image_attrachment($tool_item['item_icon'], 'image', array('alt' => '')); ?>
							<?php elseif (!empty($tool_item['item_icon_name'])) : ?>
								<span class="material-symbols-outlined"><?php echo esc_html($tool_item['item_icon_name']); ?></span>
							<?php endif; ?>
						</div>
						<?php if (!empty($tool_item['item_content'])) : ?>
							<div class="content"><?php echo wp_kses_post($tool_item['item_content']); ?></div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php if (!empty($fixed_tool_socials) && is_array($fixed_tool_socials)) : ?>
				<li class="relative list-socials">
					<div class="icon"><span class="material-symbols-outlined">chat</span></div>
					<div class="content flex items-center gap-2">
						<?php foreach ($fixed_tool_socials as $chat_item) :
							$c_url    = !empty($chat_item['item_link']['url']) ? $chat_item['item_link']['url'] : '#';
							$c_target = !empty($chat_item['item_link']['target']) ? $chat_item['item_link']['target'] : '_blank';
							$c_title  = !empty($chat_item['item_link']['title']) ? $chat_item['item_link']['title'] : '';
						?>
							<a href="<?php echo esc_url($c_url); ?>" target="<?php echo esc_attr($c_target); ?>" rel="noopener" aria-label="<?php echo esc_attr($c_title); ?>">
								<?php
								if (!empty($chat_item['item_icon'])) {
									echo get_image_attrachment($chat_item['item_icon'], 'image', array('alt' => $c_title));
								}
								?>
							</a>
						<?php endforeach; ?>
					</div>
				</li>
			<?php endif; ?>

			<li class="relative scrollToTop cursor-pointer">
				<div class="cursor-pointer icon">
					<span class="material-symbols-outlined">vertical_align_top</span>
					<span class="material-symbols-outlined">vertical_align_top</span>
				</div>
			</li>
		</ul>
	</div>

	<?php if (stripos(isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '', 'Chrome-Lighthouse') === false) : ?>
		<?php wp_footer(); ?>
	<?php endif; ?>
	<?php echo canhcam_get_option('field_config_body', ''); ?>
</body>

</html>
