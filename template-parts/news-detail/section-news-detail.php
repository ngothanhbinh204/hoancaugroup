<?php
/**
 * News Detail Section: Nội dung bài viết.
 *
 * @package Canhcam
 */

$post_id    = get_the_ID();
$permalink  = get_permalink($post_id);
$title      = get_the_title($post_id);
$cats       = get_the_category($post_id);
$cat_name   = !empty($cats[0]->name) ? $cats[0]->name : '';
$share_url  = rawurlencode($permalink);
$share_text = rawurlencode($title);
?>
<section class="news-detail xl:pt-15 xl:pb-20 py-10">
	<div class="container">
		<div class="box-content rem:max-w-[1056px] w-full mx-auto">
			<div class="wrap-heading mb-5">
				<h1 class="title heading-2 font-bold tracking-[-0.72px] text-Primary-1 mb-5"><?php echo esc_html($title); ?></h1>
				<div class="wrapper flex items-center gap-4">
					<div class="wrap-left flex items-center gap-4 body-3">
						<time datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html(get_the_date('d/m/Y', $post_id)); ?></time>
						<?php if ($cat_name !== '') : ?>
							<span class="separator size-1 bg-Primary-1"></span>
							<span class="category text-Primary-1"><?php echo esc_html($cat_name); ?></span>
						<?php endif; ?>
					</div>
					<div class="line flex-1 bg-Primary-1 h-[1px]"></div>
					<div class="wrap-social">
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
				</div>
				<div class="format-content body-1 space-y-5 mt-5">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</div>
</section>
