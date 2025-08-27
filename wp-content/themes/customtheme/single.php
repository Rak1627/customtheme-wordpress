<?php
/**
 * The template for displaying single blog posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package customTheme
 */

get_header();

// Increment post views
set_post_views(get_the_ID());
?>

<main class="page_content">
	<?php while (have_posts()): the_post(); ?>
		
		<!-- Page Banner Section -->
		<section class="page_banner decoration_wrapper">
			<div class="container">
				<h1 class="page_title"><?php the_title(); ?></h1>
				<ul class="breadcrumb_nav unordered_list justify-content-center justify-content-lg-start">
					<li><a href="<?php echo home_url('/'); ?>">Home</a></li>
					<li>Blog Details</li>
				</ul>
			</div>
			<div class="decoration_item shape_leaf_1">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_left.svg" alt="Shape Leaf - Talking Minds - Psychotherapist Site Template">
			</div>
			<div class="decoration_item shape_leaf_2">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_right.svg" alt="Shape Leaf - Talking Minds - Psychotherapist Site Template">
			</div>
		</section>

		<!-- Blog Details Section -->
		<section class="blog_details_section section_space_lg pb-0">
			<div class="container">
				<div class="row">
					<div class="col-lg-8">
						<!-- Featured Image -->
						<div class="details_image">
							<?php if (has_post_thumbnail()): ?>
								<?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
							<?php else: ?>
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog_details_image_1-min.jpg" alt="<?php the_title(); ?>">
							<?php endif; ?>
						</div>

						<!-- Post Content -->
						<div class="details_content">
							<ul class="post_meta unordered_list mb-4">
								<li><i class="fa-regular fa-calendar-days"></i> <?php echo get_the_date('j F Y'); ?></li>
								<li><a href="#!"><i class="fa-regular fa-eye"></i> <?php echo get_post_views(get_the_ID()); ?> Views</a></li>
								<li><a href="#comments"><i class="fa-regular fa-comment"></i> <?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></a></li>
							</ul>

							<!-- Post Content -->
							<div class="post_content">
								<?php 
								the_content();
								
								wp_link_pages(array(
									'before' => '<div class="page-links">' . esc_html__('Pages:', 'customtheme'),
									'after'  => '</div>',
								));
								?>
							</div>

							<!-- Tags and Social Share -->
							<div class="post_tagsandshare">
								<div class="row">
									<div class="col-md-6">
										<h4 class="wrap_title">Related Tags</h4>
										<ul class="post_tags unordered_list">
											<?php
											$tags = get_the_tags();
											if ($tags):
												foreach($tags as $tag): ?>
													<li><a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"><?php echo esc_html($tag->name); ?></a></li>
												<?php endforeach;
											else: ?>
												<li><a href="#">No Tags</a></li>
											<?php endif; ?>
										</ul>
									</div>
									<div class="col-md-6">
										<h4 class="wrap_title text-md-end">Share:</h4>
										<ul class="social_links unordered_list justify-content-md-end">
											<li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
											<li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
											<li><a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
											<li><a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' - ' . get_permalink()); ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>
										</ul>
									</div>
								</div>
							</div>

							<!-- Previous/Next Post Navigation -->
							<div class="prev_next_post_nav">
								<?php
								$prev_post = get_previous_post();
								$next_post = get_next_post();
								?>
								
								<?php if ($prev_post): ?>
									<a href="<?php echo get_permalink($prev_post->ID); ?>">
										<span class="item_icon"><i class="fa-regular fa-angle-left"></i></span>
										<span class="item_content">
											<b>Previous</b> 
											<strong><?php echo wp_trim_words($prev_post->post_title, 6, '...'); ?></strong>
										</span>
									</a>
								<?php endif; ?>

								<?php if ($next_post): ?>
									<a href="<?php echo get_permalink($next_post->ID); ?>">
										<span class="item_icon"><i class="fa-regular fa-angle-right"></i></span>
										<span class="item_content">
											<b>Next</b> 
											<strong><?php echo wp_trim_words($next_post->post_title, 6, '...'); ?></strong>
										</span>
									</a>
								<?php endif; ?>
							</div>
						</div>

						<!-- Author Bio -->
						<?php 
						$author_id = get_the_author_meta('ID');
						$author_bio = get_the_author_meta('description');
						$author_designation = get_field('author_designation', 'user_' . $author_id);
						if ($author_bio || $author_designation): ?>
							<div class="blog_post_author">
								<div class="author_image">
									<?php echo get_avatar($author_id, 80); ?>
								</div>
								<div class="author_content">
									<h4 class="author_name"><?php the_author(); ?></h4>
									<?php if ($author_designation): ?>
										<span class="author_designation"><?php echo esc_html($author_designation); ?></span>
									<?php endif; ?>
									<?php if ($author_bio): ?>
										<p class="mb-0"><?php echo esc_html($author_bio); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<!-- Comments Section -->
						<?php if (comments_open() || get_comments_number()): ?>
							<div class="comment_area section_space_lg pb-0">
								<?php comments_template(); ?>
							</div>
						<?php endif; ?>
					</div>

					<!-- Sidebar -->
					<div class="col-lg-4">
						<aside class="sidebar ps-lg-4">
							<!-- Search Form -->
							<div class="form-group">
								<form role="search" method="get" action="<?php echo home_url('/'); ?>">
									<input id="sidebar_search" class="form-control" type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="Search">
									<button type="submit" class="input_icon">
										<i class="fa-regular fa-magnifying-glass"></i>
									</button>
								</form>
							</div>

							<!-- Categories Widget -->
							<div class="sidebar_widget">
								<h3 class="sidebar_widget_title">
									<span class="title_icon">
										<img src="<?php echo get_template_directory_uri(); ?>/assets/images/site_logo/favourite_icon.svg" alt="Talking Minds - Psychotherapist Site Template">
									</span>
									<span class="title_text">Categories</span>
								</h3>
								<ul class="post_category_list unordered_list_block">
									<?php
									$categories = get_categories(array('hide_empty' => true));
									foreach ($categories as $category): ?>
										<li>
											<a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
												<span class="category_name"><?php echo esc_html($category->name); ?></span>
												<span class="category_counter"><?php echo $category->count; ?></span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>

							<!-- Recommended Articles Widget -->
							<div class="sidebar_widget">
								<h3 class="sidebar_widget_title">
									<span class="title_icon">
										<img src="<?php echo get_template_directory_uri(); ?>/assets/images/site_logo/favourite_icon.svg" alt="Talking Minds - Psychotherapist Site Template">
									</span>
									<span class="title_text">Recommended Articles</span>
								</h3>
								<ul class="reecommended_post_group unordered_list_block">
									<?php
									$recommended_posts = new WP_Query(array(
										'posts_per_page' => 3,
										'post_status' => 'publish',
										'orderby' => 'comment_count',
										'order' => 'DESC',
										'post__not_in' => array(get_the_ID())
									));

									if ($recommended_posts->have_posts()):
										while ($recommended_posts->have_posts()): $recommended_posts->the_post(); ?>
											<li>
												<div class="blog_item_small">
													<div class="blog_image">
														<a class="blog_image_wrap" href="<?php the_permalink(); ?>">
															<?php if (has_post_thumbnail()): ?>
																<?php the_post_thumbnail('thumbnail', array('alt' => get_the_title())); ?>
															<?php else: ?>
																<img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/small_blog_image_1.jpg" alt="<?php the_title(); ?>">
															<?php endif; ?>
														</a>
													</div>
													<div class="blog_content">
														<h3 class="item_title">
															<a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), 8, '...'); ?></a>
														</h3>
														<ul class="post_meta unordered_list">
															<li><?php echo get_the_date('j F Y'); ?></li>
															<li><a href="<?php the_permalink(); ?>"><?php echo get_post_views(get_the_ID()); ?> Views</a></li>
															<li><a href="<?php the_permalink(); ?>#comments"><?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></a></li>
														</ul>
													</div>
												</div>
											</li>
										<?php endwhile;
										wp_reset_postdata();
									endif; ?>
								</ul>
							</div>

							<!-- Popular Tags Widget -->
							<div class="sidebar_widget">
								<h3 class="sidebar_widget_title">
									<span class="title_icon">
										<img src="<?php echo get_template_directory_uri(); ?>/assets/images/site_logo/favourite_icon.svg" alt="Talking Minds - Psychotherapist Site Template">
									</span>
									<span class="title_text">Popular Tags</span>
								</h3>
								<ul class="post_tags unordered_list">
									<?php
									$tags = get_tags(array('orderby' => 'count', 'order' => 'DESC', 'number' => 10));
									foreach ($tags as $tag): ?>
										<li><a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"><?php echo esc_html($tag->name); ?></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</section>

		<!-- Related Articles Section -->
		<section class="blog_section section_space_lg">
			<div class="container">
				<div class="section_heading">
					<h2 class="section_heading_text mb-0">Recommended Articles</h2>
				</div>
				<div class="row">
					<?php
					$related_posts = get_related_posts(get_the_ID(), 3);
					if ($related_posts->have_posts()):
						while ($related_posts->have_posts()): $related_posts->the_post(); ?>
							<div class="col-lg-4">
								<div class="blog_item">
									<div class="blog_image">
										<a class="blog_image_wrap" href="<?php the_permalink(); ?>">
											<?php if (has_post_thumbnail()): ?>
												<?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
											<?php else: ?>
												<img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog_image_9-min.jpg" alt="<?php the_title(); ?>">
											<?php endif; ?>
										</a>
									</div>
									<div class="blog_content">
										<ul class="post_category unordered_list">
											<?php 
											$categories = get_the_category();
											if (!empty($categories)): ?>
												<li><a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>"><?php echo esc_html($categories[0]->name); ?></a></li>
											<?php else: ?>
												<li><a href="#">Uncategorized</a></li>
											<?php endif; ?>
										</ul>
										<ul class="post_meta unordered_list">
											<li><?php echo get_the_date('j F Y'); ?></li>
											<li><a href="<?php the_permalink(); ?>"><?php echo get_post_views(get_the_ID()); ?> Views</a></li>
											<li><a href="<?php the_permalink(); ?>#comments"><?php comments_number('No Comments', '1 Comment', '% Comments'); ?></a></li>
										</ul>
										<h3 class="item_title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
										<p><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
										<a class="btn-link" href="<?php the_permalink(); ?>">
											<span class="btn_text">Read More</span>
											<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
										</a>
									</div>
								</div>
							</div>
						<?php endwhile;
						wp_reset_postdata();
					endif; ?>
				</div>
			</div>
		</section>

	<?php endwhile; ?>
</main>

<?php
get_footer();
