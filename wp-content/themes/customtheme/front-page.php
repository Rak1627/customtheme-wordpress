<?php
/**
 * The front page template file
 *
 * This is the template that displays the front page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package customTheme
 */

get_header();
?>

<div class="page_wrapper">
	<main class="page_content">
		
		<!-- Hero Section -->
		<section class="hero_section decoration_wrapper">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<div class="hero_content_wrap">
							<h1 class="heading_text">
								<?php echo get_field('hero_title'); ?>
							</h1>
							<p class="heading_description">
								<?php echo get_field('hero-description'); ?>
							</p>
							<ul class="btns_group unordered_list">
								<li>
									<a class="btn btn-primary" href="<?php echo get_field('hero-primary-btn-url') ?: '#'; ?>">
										<span class="btn_text" data-text="<?php echo get_field('hero-primary-btn-text') ?: 'Get A Consultation'; ?>">
											<?php echo get_field('hero-primary-btn-text') ?: 'Get A Consultation'; ?>
										</span>
										<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
									</a>
								</li>
								<li>
									<a class="btn btn-outline-secondary" href="<?php echo get_field('hero-secondary-btn-url') ?: '#'; ?>">
										<span class="btn_text" data-text="<?php echo get_field('hero-secondary-btn-text') ?: 'Learn More'; ?>">
											<?php echo get_field('hero-secondary-btn-text') ?: 'Learn More'; ?>
										</span>
										<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
									</a>
								</li>
							</ul>
							
							<!-- Hero Counter -->
							<?php if (have_rows('hero-counters')): ?>
							<ul class="hero_section_counter unordered_list">
								<?php while (have_rows('hero-counters')): the_row(); ?>
								<li>
									<div class="counter_item">
										<div class="counter_value mb-0">
											<span class="odometer" data-count="<?php the_sub_field('counter_number'); ?>">0</span>
											<span><?php the_sub_field('counter_symbol'); ?></span>
										</div>
										<hr>
										<p class="counter_description mb-0"><?php the_sub_field('counter_text'); ?></p>
									</div>
								</li>
								<?php endwhile; ?>
							</ul>
							<?php else: ?>
							<!-- Default Counters -->
							<ul class="hero_section_counter unordered_list">
								<li>
									<div class="counter_item">
										<div class="counter_value mb-0">
											<span class="odometer" data-count="20">0</span> <span>+</span>
										</div>
										<hr>
										<p class="counter_description mb-0">The years of our experience</p>
									</div>
								</li>
								<li>
									<div class="counter_item">
										<div class="counter_value mb-0">
											<span class="odometer" data-count="840">0</span> <span>+</span>
										</div>
										<hr>
										<p class="counter_description mb-0">Patients received help this year</p>
									</div>
								</li>
								<li>
									<div class="counter_item">
										<div class="counter_value mb-0">
											<span class="odometer" data-count="98">0</span> <span>%</span>
										</div>
										<hr>
										<p class="counter_description mb-0">Client improved their condition</p>
									</div>
								</li>
							</ul>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="hero_image_wrap">
							<?php 
							$hero_image = get_field('hero-image');
							if ($hero_image): ?>
								<img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt'] ?: get_bloginfo('name') . ' - Hero Image'); ?>">
							<?php else: ?>
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero/hero_image_1-min.jpg" alt="<?php bloginfo('name'); ?> - Hero Image">
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
			<div class="decoration_item shape_blur_shadow"></div>
			<div class="decoration_item shape_leaf">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_left_top.svg" alt="Shape Leaf">
			</div>
		</section>

		<!-- Services Section -->
		<section class="service_section section_space_lg bg_primary_light">
			<div class="container">
				<div class="section_heading text-center">
					<h2 class="section_heading_text">
						<?php echo get_field('services-title') ?: "What I'm Offer"; ?>
					</h2>
					<p class="section_heading_description mb-0">
						<?php echo get_field('services-description') ?: 'Lorem Ipsum is simply dummy text of the printing and typesetting industry'; ?>
					</p>
				</div>
				<div class="row justify-content-center">
					<?php 
					$services_query = new WP_Query(array(
						'post_type' => 'service',
						'posts_per_page' => 3,
						'post_status' => 'publish',
						'orderby' => 'menu_order',
						'order' => 'ASC'
					));
					
					if ($services_query->have_posts()): 
						while ($services_query->have_posts()): $services_query->the_post(); ?>
						<div class="col-lg-4 col-md-6 col-sm-6">
							<div class="service_item">
								<div class="item_icon">
									<?php 
									$service_icon_class = get_field('service_icon_class');
									$service_icon_image = get_field('service_icon');
									
									if ($service_icon_class): ?>
										<i class="<?php echo esc_attr($service_icon_class); ?>"></i>
									<?php elseif ($service_icon_image): ?>
										<img src="<?php echo esc_url($service_icon_image['url']); ?>" alt="<?php the_title(); ?>">
									<?php elseif (has_post_thumbnail()): ?>
										<?php the_post_thumbnail('thumbnail', array('alt' => get_the_title())); ?>
									<?php else: ?>
										<i class="fa-solid fa-brain"></i>
									<?php endif; ?>
								</div>
								<div class="item_contact">
									<h3 class="item_title"><?php the_title(); ?></h3>
									<p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
									<a class="btn-link" href="<?php the_permalink(); ?>">
										<span class="btn_text">More Info</span>
										<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
									</a>
								</div>
							</div>
						</div>
						<?php endwhile; 
						wp_reset_postdata();
					else: ?>
					<!-- Default Services -->
					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="service_item">
							<div class="item_icon">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_brain.svg" alt="Depression Therapy">
							</div>
							<div class="item_contact">
								<h3 class="item_title">Depression Therapy</h3>
								<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusant doloremqe laudantium.</p>
								<a class="btn-link" href="#">
									<span class="btn_text">More Info</span>
									<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="service_item">
							<div class="item_icon">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_head_double.svg" alt="Couples Counseling">
							</div>
							<div class="item_contact">
								<h3 class="item_title">Couples Counseling</h3>
								<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusant doloremqe laudantium.</p>
								<a class="btn-link" href="#">
									<span class="btn_text">More Info</span>
									<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="service_item">
							<div class="item_icon">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_head.svg" alt="Relationships">
							</div>
							<div class="item_contact">
								<h3 class="item_title">Relationships</h3>
								<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusant doloremqe laudantium.</p>
								<a class="btn-link" href="#">
									<span class="btn_text">More Info</span>
									<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
								</a>
							</div>
						</div>
					</div>
					<?php endif; ?>
				</div>
				<div class="btn_wrap pb-0 text-center">
					<a class="btn btn-primary" href="<?php echo get_field('services-btn-url') ?: '#'; ?>">
						<span class="btn_text" data-text="<?php echo get_field('services-btn-text') ?: 'All Programs'; ?>">
							<?php echo get_field('services-btn-text') ?: 'All Programs'; ?>
						</span>
						<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
					</a>
				</div>
			</div>
		</section>

		<!-- About Section -->
		<section class="about_section section_space_lg">
			<div class="container">
				<div class="row align-items-center justify-content-lg-between">
					<div class="col-lg-6 order-lg-last">
						<div class="image_widget">
							<?php 
							$about_image = get_field('about-image');
							if ($about_image): ?>
								<img src="<?php echo esc_url($about_image['url']); ?>" alt="<?php echo esc_attr($about_image['alt'] ?: 'About ' . get_bloginfo('name')); ?>">
							<?php else: ?>
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/about_image_1-min.jpg" alt="About <?php bloginfo('name'); ?>">
							<?php endif; ?>
							<div class="image_shape bg_primary_light"></div>
							<?php $about_video = get_field('about-video-url'); ?>
							<?php if ($about_video): ?>
							<div class="about_video_icon">
								<a class="video_play_btn popup_video" href="<?php echo esc_url($about_video); ?>">
									<i class="fa-duotone fa-play"></i>
								</a>
							</div>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="about_content">
							<div class="section_heading mb-4">
								<h2 class="section_heading_text">
									<mark><?php echo get_field('about-doctor-name') ?: 'Dr. Merry Stone'; ?></mark> — <?php echo get_field('about-doctor-title') ?: 'Licensed Mental Health Counselor, Psychotherapist'; ?>
								</h2>
								<p class="section_heading_description mb-0">
									<?php echo get_field('about-description') ?: 'It is a long established fact that a reader will be distracted by the readable content of a page. Sed ut perspiciatis unde omnis iste natus error.'; ?>
								</p>
							</div>
							<div class="row">
								<?php if (have_rows('about-features')): ?>
									<?php 
									$features = get_field('about-features');
									$total_features = count($features);
									$half_point = ceil($total_features / 2);
									?>
									<div class="col-md-6">
										<ul class="info_list unordered_list_block">
											<?php 
											$count = 0;
											while (have_rows('about-features')): the_row(); 
												$count++;
												if ($count <= $half_point):
											?>
											<li>
												<span class="info_icon"><i class="fa-light fa-circle-check"></i></span>
												<span class="info_text"><?php the_sub_field('feature-text'); ?></span>
											</li>
											<?php endif; ?>
											<?php endwhile; ?>
										</ul>
									</div>
									<div class="col-md-6">
										<ul class="info_list unordered_list_block">
											<?php 
											$count = 0;
											while (have_rows('about-features')): the_row(); 
												$count++;
												if ($count > $half_point):
											?>
											<li>
												<span class="info_icon"><i class="fa-light fa-circle-check"></i></span>
												<span class="info_text"><?php the_sub_field('feature-text'); ?></span>
											</li>
											<?php endif; ?>
											<?php endwhile; ?>
										</ul>
									</div>
								<?php else: ?>
								<div class="col-md-6">
									<ul class="info_list unordered_list_block">
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Personal Consultations</span></li>
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Group Therapy</span></li>
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Online Therapy</span></li>
									</ul>
								</div>
								<div class="col-md-6">
									<ul class="info_list unordered_list_block">
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Unique technique</span></li>
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Couple Problem</span></li>
									</ul>
								</div>
								<?php endif; ?>
							</div>
							<div class="btn_wrap pb-0">
								<a class="btn btn-primary" href="<?php echo get_field('about-btn-url') ?: '#'; ?>">
									<span class="btn_text" data-text="<?php echo get_field('about-btn-text') ?: 'Learn More'; ?>">
										<?php echo get_field('about-btn-text') ?: 'Learn More'; ?>
									</span>
									<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Testimonial Section -->
		<section class="testimonial_section section_space_lg">
			<div class="container">
				<div class="section_heading text-center">
					<h2 class="section_heading_text">
						<?php the_theme_option('testimonials_title', 'What Patients Say'); ?>
					</h2>
					<p class="section_heading_description mb-0">
						<?php the_theme_option('testimonials_description', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry'); ?>
					</p>
				</div>
				<div class="testimonial_carousel">
					<div class="carousel_2col row" data-slick='{"arrows":false}'>
						<?php if (has_theme_repeater('testimonials', 'option')): ?>
							<?php while (have_rows('testimonials', 'option')): the_row(); ?>
							<div class="carousel_item col-">
								<div class="testimonial_item">
									<ul class="rating_star unordered_list">
										<?php 
										$rating = get_sub_field('rating') ?: 5;
										for ($i = 1; $i <= 5; $i++): ?>
											<li><i class="fa-solid fa-star<?php echo ($i <= $rating) ? '' : '-o'; ?>"></i></li>
										<?php endfor; ?>
									</ul>
									<div class="author_box">
										<div class="author_box_image">
											<?php 
											$author_image = get_sub_field('author_image');
											if ($author_image): ?>
												<img src="<?php echo esc_url($author_image['url']); ?>" alt="<?php the_sub_field('author_name'); ?>">
											<?php else: ?>
												<img src="<?php echo get_template_directory_uri(); ?>/assets/images/meta/author_image_1.png" alt="<?php the_sub_field('author_name'); ?>">
											<?php endif; ?>
										</div>
										<div class="author_box_content">
											<h3 class="author_box_name"><?php the_sub_field('author_name'); ?></h3>
											<span class="author_box_designation"><?php the_sub_field('author_designation'); ?></span>
										</div>
									</div>
									<p class="mb-0"><?php the_sub_field('testimonial_text'); ?></p>
								</div>
							</div>
							<?php endwhile; ?>
						<?php else: ?>
						<!-- Default Testimonials -->
						<div class="carousel_item col-">
							<div class="testimonial_item">
								<ul class="rating_star unordered_list">
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
								</ul>
								<div class="author_box">
									<div class="author_box_image">
										<img src="<?php echo get_template_directory_uri(); ?>/assets/images/meta/author_image_1.png" alt="Kerry Banks">
									</div>
									<div class="author_box_content">
										<h3 class="author_box_name">Kerry Banks</h3>
										<span class="author_box_designation">Housewife</span>
									</div>
								</div>
								<p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting text industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
							</div>
						</div>
						<div class="carousel_item col-">
							<div class="testimonial_item">
								<ul class="rating_star unordered_list">
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
								</ul>
								<div class="author_box">
									<div class="author_box_image">
										<img src="<?php echo get_template_directory_uri(); ?>/assets/images/meta/author_image_1.png" alt="Damian York">
									</div>
									<div class="author_box_content">
										<h3 class="author_box_name">Damian York</h3>
										<span class="author_box_designation">Entrepreneur</span>
									</div>
								</div>
								<p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
							</div>
						</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- Consultation Form Section -->
		<section class="consultation_section">
			<div class="container">
				<div class="consultation_form bg_primary_light decoration_wrapper">
					<div class="section_heading text-center">
						<h2 class="section_heading_text mb-0">
							<span class="d-md-block"><?php the_theme_option('consultation_title', 'Get your first free'); ?></span> 
							<?php the_theme_option('consultation_subtitle', 'online consultation'); ?>
						</h2>
					</div>
					<div class="row justify-content-center">
						<div class="col-lg-7">
							<form class="consultation_form_wrapper" method="POST" action="#" id="consultation-form">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="input_name">Name</label>
											<input id="input_name" class="form-control" type="text" name="name" placeholder="Your Name" required>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="input_phone">Phone</label>
											<input id="input_phone" class="form-control" type="tel" name="phone" placeholder="Mobile phone number" required>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="select_therapy">Section</label>
											<select id="select_therapy" class="form-select" name="therapy" aria-label="Therapy Select Options" required>
												<option value="" selected>Select Therapy</option>
												<option value="Depression Therapy">Depression Therapy</option>
												<option value="Couples Counseling">Couples Counseling</option>
												<option value="Relationships">Relationships</option>
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="input_calendar">Date</label>
											<input id="input_calendar" class="form-control" type="date" name="date" required>
										</div>
									</div>
								</div>
								<div class="btn_wrap pb-0 text-center">
									<button type="submit" class="btn btn-primary">
										<span class="btn_text" data-text="Get A Consultation">Get A Consultation</span>
										<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
									</button>
								</div>
							</form>
						</div>
					</div>
					<div class="decoration_item shape_leaf_1">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_right_top.svg" alt="Shape Leaf">
					</div>
					<div class="decoration_item shape_leaf_2">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_left_bottom.svg" alt="Shape Leaf">
					</div>
				</div>
			</div>
		</section>

		<!-- Latest Blog Posts -->
		<section class="blog_section section_space_lg">
			<div class="container">
				<div class="section_heading">
					<div class="row align-items-center">
						<div class="col-md-6">
							<h2 class="section_heading_text mb-0">
								<?php the_theme_option('blog_title', 'Latest Articles'); ?>
							</h2>
						</div>
						<div class="col-md-6 d-none d-md-flex justify-content-end">
							<a class="btn btn-primary" href="<?php echo get_permalink(get_option('page_for_posts')); ?>">
								<span class="btn_text" data-text="Read More Articles">Read More Articles</span>
								<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
							</a>
						</div>
					</div>
				</div>
				<div class="row justify-content-center">
					<?php
					$blog_posts = new WP_Query(array(
						'post_type' => 'post',
						'posts_per_page' => 3,
						'post_status' => 'publish'
					));

					if ($blog_posts->have_posts()) :
						while ($blog_posts->have_posts()) : $blog_posts->the_post(); ?>
						<div class="col-lg-4 col-md-6 col-sm-6">
							<div class="blog_item">
								<div class="blog_image">
									<a class="blog_image_wrap" href="<?php the_permalink(); ?>">
										<?php if (has_post_thumbnail()): ?>
											<?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
										<?php else: ?>
											<img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog_image_1-min.jpg" alt="<?php the_title(); ?>">
										<?php endif; ?>
									</a>
								</div>
								<div class="blog_content">
									<ul class="post_category unordered_list">
										<?php 
										$categories = get_the_category();
										if ($categories) {
											foreach ($categories as $category) {
												echo '<li><a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a></li>';
											}
										} else {
											echo '<li><a href="#">Uncategorized</a></li>';
										}
										?>
									</ul>
									<ul class="post_meta unordered_list">
										<li><?php echo get_the_date(); ?></li>
										<li><a href="<?php the_permalink(); ?>"><?php echo get_comments_number(); ?> Comments</a></li>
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
					else: ?>
					<div class="col-12 text-center">
						<p>No blog posts found. <a href="<?php echo admin_url('post-new.php'); ?>">Create your first post</a>.</p>
					</div>
					<?php endif; ?>
				</div>
				<div class="btn_wrap pb-0 text-center d-md-none d-block">
					<a class="btn btn-primary" href="<?php echo get_permalink(get_option('page_for_posts')); ?>">
						<span class="btn_text" data-text="Read More Articles">Read More Articles</span>
						<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
					</a>
				</div>
			</div>
		</section>

	</main>
</div>

<?php
get_footer();
?>