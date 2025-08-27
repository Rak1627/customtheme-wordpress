<?php
/**
 * Template for displaying the Blog page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package customTheme
 */

get_header();
?>

<main class="page_content">
	<!-- Page Banner Section -->
	<section class="page_banner decoration_wrapper">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<h1 class="page_title mb-0">
						<?php echo get_field('blog_page_title') ?: 'Blog Grid'; ?>
					</h1>
				</div>
				<div class="col-lg-6">
					<ul class="breadcrumb_nav unordered_list justify-content-md-end justify-content-center">
						<li><a href="<?php echo home_url('/'); ?>">Home</a></li>
						<li><?php echo get_field('blog_page_title') ?: 'Blog'; ?></li>
					</ul>
				</div>
			</div>
		</div>
		<div class="decoration_item shape_leaf_1">
			<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_left.svg" alt="Shape Leaf - Talking Minds - Psychotherapist Site Template">
		</div>
		<div class="decoration_item shape_leaf_2">
			<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_right.svg" alt="Shape Leaf - Talking Minds - Psychotherapist Site Template">
		</div>
	</section>

	<!-- Blog Section -->
	<section class="blog_section section_space_lg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="row">
						<?php
						$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
						$blog_posts = new WP_Query(array(
							'post_type' => 'post',
							'posts_per_page' => 6,
							'paged' => $paged,
							'post_status' => 'publish'
						));

						if ($blog_posts->have_posts()):
							while ($blog_posts->have_posts()): $blog_posts->the_post(); ?>
								<div class="col-md-6">
									<div class="blog_item">
										<div class="blog_image">
											<a class="blog_image_wrap" href="<?php the_permalink(); ?>">
												<?php if (has_post_thumbnail()): ?>
													<?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
												<?php else: ?>
													<img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog_image_4-min.jpg" alt="<?php the_title(); ?>">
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
												<li><a href="<?php the_permalink(); ?>#comments"><?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></a></li>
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
						else: ?>
							<div class="col-12">
								<div class="blog_item">
									<div class="blog_content">
										<h3>No posts found</h3>
										<p>Sorry, no posts were found. Please check back later.</p>
										<a class="btn btn-primary" href="<?php echo home_url('/'); ?>">
											<span class="btn_text">Go Home</span>
											<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
										</a>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>
					
					<!-- Pagination -->
					<?php
					echo paginate_links(array(
						'total' => $blog_posts->max_num_pages,
						'current' => $paged,
						'mid_size' => 2,
						'prev_text' => '<i class="fa-solid fa-angle-left"></i>',
						'next_text' => '<i class="fa-solid fa-angle-right"></i>',
						'type' => 'list',
						'class' => 'pagination_nav unordered_list justify-content-center'
					));
					wp_reset_postdata();
					?>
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
									'order' => 'DESC'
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
</main>

<?php
get_footer();
?>