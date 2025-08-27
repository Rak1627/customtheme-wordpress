<?php
/**
 * Template for displaying the About page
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
						<?php echo get_field('page_banner_title') ?: 'About'; ?>
					</h1>
				</div>
				<div class="col-lg-6">
					<ul class="breadcrumb_nav unordered_list justify-content-lg-end justify-content-center">
						<li><a href="<?php echo home_url('/'); ?>">Home</a></li>
						<li><?php echo get_field('page_banner_title') ?: 'About'; ?></li>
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

	<!-- About Section -->
	<section class="about_section section_space_lg">
		<div class="container">
			<div class="row align-items-center justify-content-lg-between">
				<div class="col-lg-6 order-lg-last">
					<div class="image_widget">
						<?php 
						$about_image = get_field('about-image');
						if ($about_image): ?>
							<img src="<?php echo esc_url($about_image['url']); ?>" alt="<?php echo esc_attr($about_image['alt']); ?>">
						<?php else: ?>
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/about_image_1-min.jpg" alt="About Image - Talking Minds – Psychotherapist Site Template">
						<?php endif; ?>
						<div class="image_shape bg_primary_light"></div>
						<div class="about_video_icon">
							<?php $about_video = get_field('about-video-url'); ?>
							<a class="video_play_btn popup_video" href="<?php echo $about_video ?: 'https://www.youtube.com/watch?v=7e90gBu4pas'; ?>">
								<i class="fa-duotone fa-play"></i>
							</a>
						</div>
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
								$half = ceil(count($features) / 2);
								$first_half = array_slice($features, 0, $half);
								$second_half = array_slice($features, $half);
								?>
								<div class="col-md-5 col-sm-6">
									<ul class="info_list unordered_list_block">
										<?php foreach($first_half as $feature): ?>
											<li>
												<span class="info_icon"><i class="fa-light fa-circle-check"></i></span>
												<span class="info_text"><?php echo $feature['feature_text']; ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
								<div class="col-md-5 col-sm-6">
									<ul class="info_list unordered_list_block">
										<?php foreach($second_half as $feature): ?>
											<li>
												<span class="info_icon"><i class="fa-light fa-circle-check"></i></span>
												<span class="info_text"><?php echo $feature['feature_text']; ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php else: ?>
								<div class="col-md-5 col-sm-6">
									<ul class="info_list unordered_list_block">
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Personal Consultations</span></li>
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Group Therapy</span></li>
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Online Therapy</span></li>
									</ul>
								</div>
								<div class="col-md-5 col-sm-6">
									<ul class="info_list unordered_list_block">
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Unique technique</span></li>
										<li><span class="info_icon"><i class="fa-light fa-circle-check"></i></span><span class="info_text">Couple Problem</span></li>
									</ul>
								</div>
							<?php endif; ?>
						</div>
						<div class="btn_wrap pb-0">
							<a class="btn btn-primary" href="<?php echo get_field('about-btn-url') ?: '#'; ?>">
								<span class="btn_text" data-text="<?php echo get_field('about-btn-text') ?: 'Learn More'; ?>"><?php echo get_field('about-btn-text') ?: 'Learn More'; ?></span>
								<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Counter/Statistics Section -->
	<section class="funfact_section">
		<div class="container">
			<div class="counter_wrapper">
				<div class="row align-items-center text-center">
					<?php if (have_rows('hero-counters')): ?>
						<?php while (have_rows('hero-counters')): the_row(); ?>
							<div class="col-lg-4 col-md-4 col-sm-4">
								<div class="counter_item">
									<div class="counter_value">
										<span class="odometer" data-count="<?php the_sub_field('counter-number'); ?>">0</span>
										<span><?php the_sub_field('counter-symbol'); ?></span>
									</div>
									<h3 class="counter_title"><?php the_sub_field('counter-text'); ?></h3>
									<p class="counter_description mb-0">
										<?php 
										$counter_desc = get_sub_field('counter-description');
										if ($counter_desc) {
											echo $counter_desc;
										} else {
											// Auto-generate description based on counter text
											$counter_text = get_sub_field('counter-text');
											if (strpos($counter_text, 'experience') !== false) {
												echo 'In psychology';
											} elseif (strpos($counter_text, 'Patients') !== false) {
												echo 'This year';
											} elseif (strpos($counter_text, 'Feedback') !== false || strpos($counter_text, 'improved') !== false) {
												echo 'From our clients';
											}
										}
										?>
									</p>
								</div>
							</div>
						<?php endwhile; ?>
					<?php else: ?>
						<div class="col-lg-4 col-md-4 col-sm-4">
							<div class="counter_item">
								<div class="counter_value"><span class="odometer" data-count="20">0</span> <span>+</span></div>
								<h3 class="counter_title">Years of experience</h3>
								<p class="counter_description mb-0">In psychology</p>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-4">
							<div class="counter_item">
								<div class="counter_value"><span class="odometer" data-count="840">0</span> <span>+</span></div>
								<h3 class="counter_title">Patients received help</h3>
								<p class="counter_description mb-0">This year</p>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-4">
							<div class="counter_item">
								<div class="counter_value"><span class="odometer" data-count="98">0</span> <span>%</span></div>
								<h3 class="counter_title">Positive Feedback</h3>
								<p class="counter_description mb-0">From our doctors</p>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Certificates Section -->
	<section class="certificate_section section_space_lg pb-0">
		<div class="container">
			<div class="section_heading text-center">
				<h2 class="section_heading_text">
					<?php echo get_field('certificates_section_title') ?: 'Certificates'; ?>
				</h2>
				<p class="section_heading_description mb-0">
					<?php echo get_field('certificates_section_description') ?: 'Lorem Ipsum is simply dummy text of the printing and typesetting industry'; ?>
				</p>
			</div>
			<div class="certificates_carousel row zoom-gallery" data-slick='{"arrows": false}'>
				<?php
				$certificates_query = new WP_Query(array(
					'post_type' => 'certificate',
					'posts_per_page' => 6,
					'post_status' => 'publish'
				));

				if ($certificates_query->have_posts()):
					while ($certificates_query->have_posts()): $certificates_query->the_post(); ?>
						<div class="col- carousel_item">
							<?php if (has_post_thumbnail()): ?>
								<a class="certificate_image popup_image" data-cursor-text="Scroll" href="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>">
									<?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endwhile;
					wp_reset_postdata();
				else: ?>
					<div class="col- carousel_item">
						<a class="certificate_image popup_image" data-cursor-text="Scroll" href="<?php echo get_template_directory_uri(); ?>/assets/images/certificate/certificate_image_1-min.jpg">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/certificate/certificate_image_1-min.jpg" alt="Talking Minds - Psychotherapist Site Template">
						</a>
					</div>
					<div class="col- carousel_item">
						<a class="certificate_image popup_image" data-cursor-text="Scroll" href="<?php echo get_template_directory_uri(); ?>/assets/images/certificate/certificate_image_2-min.jpg">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/certificate/certificate_image_2-min.jpg" alt="Talking Minds - Psychotherapist Site Template">
						</a>
					</div>
					<div class="col- carousel_item">
						<a class="certificate_image popup_image" data-cursor-text="Scroll" href="<?php echo get_template_directory_uri(); ?>/assets/images/certificate/certificate_image_3-min.jpg">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/certificate/certificate_image_3-min.jpg" alt="Talking Minds - Psychotherapist Site Template">
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Work Process Section -->
	<section class="work_process_section section_space_lg">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 order-lg-last">
					<div class="images_group_widget">
						<ul class="unordered_list">
							<li>
								<?php 
								$process_image_1 = get_field('process_image_1');
								$process_image_2 = get_field('process_image_2');
								$process_image_3 = get_field('process_image_3'); 
								$process_image_4 = get_field('process_image_4');
								?>
								<img src="<?php echo $process_image_1 ? esc_url($process_image_1['url']) : get_template_directory_uri() . '/assets/images/about/about_image_6-min.png'; ?>" alt="Talking Minds - Psychotherapist Site Template">
								<img src="<?php echo $process_image_2 ? esc_url($process_image_2['url']) : get_template_directory_uri() . '/assets/images/about/about_image_7-min.png'; ?>" alt="Talking Minds - Psychotherapist Site Template">
							</li>
							<li>
								<img src="<?php echo $process_image_3 ? esc_url($process_image_3['url']) : get_template_directory_uri() . '/assets/images/about/about_image_8-min.png'; ?>" alt="Talking Minds - Psychotherapist Site Template">
								<img src="<?php echo $process_image_4 ? esc_url($process_image_4['url']) : get_template_directory_uri() . '/assets/images/about/about_image_9-min.png'; ?>" alt="Talking Minds - Psychotherapist Site Template">
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="section_heading">
						<h2 class="section_heading_text mb-0">
							<?php echo get_field('process_section_title') ?: 'Stages of consultation with patients on mental health'; ?>
						</h2>
					</div>
					<div class="row">
						<?php if (have_rows('consultation_process_steps')): ?>
							<?php 
							$step_counter = 1;
							while (have_rows('consultation_process_steps')): the_row(); ?>
								<div class="col-md-6 col-sm-6">
									<div class="work_process_item">
										<div class="serial_number"><?php echo sprintf('%02d', $step_counter); ?></div>
										<h3 class="item_title"><?php the_sub_field('process_step_title'); ?></h3>
										<p class="mb-0"><?php the_sub_field('process_step_description'); ?></p>
									</div>
								</div>
							<?php 
							$step_counter++;
							endwhile; ?>
						<?php else: ?>
							<div class="col-md-6 col-sm-6">
								<div class="work_process_item">
									<div class="serial_number">01</div>
									<h3 class="item_title">Request on the site</h3>
									<p class="mb-0">Sed ut perspiciatis unde omnis iste natus error sit voluptatem</p>
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="work_process_item">
									<div class="serial_number">02</div>
									<h3 class="item_title">Timing</h3>
									<p class="mb-0">Sed ut perspiciatis unde omnis iste natus error sit voluptatem</p>
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="work_process_item">
									<div class="serial_number">03</div>
									<h3 class="item_title">Conducting a session</h3>
									<p class="mb-0">Sed ut perspiciatis unde omnis iste natus error sit voluptatem</p>
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="work_process_item">
									<div class="serial_number">04</div>
									<h3 class="item_title">Satisfied review</h3>
									<p class="mb-0">Sed ut perspiciatis unde omnis iste natus error sit voluptatem</p>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Services Section -->
	<section class="service_section section_space_lg bg_primary_light">
		<div class="container">
			<div class="section_heading text-center">
				<h2 class="section_heading_text">
					<?php echo get_field('about_services_title') ?: "What I'm Offer"; ?>
				</h2>
				<p class="section_heading_description mb-0">
					<?php echo get_field('about_services_description') ?: 'Lorem Ipsum is simply dummy text of the printing and typesetting industry'; ?>
				</p>
			</div>
			<div class="row justify-content-center">
				<?php
				$services_query = new WP_Query(array(
					'post_type' => 'service',
					'posts_per_page' => 6,
					'post_status' => 'publish'
				));

				if ($services_query->have_posts()):
					while ($services_query->have_posts()): $services_query->the_post(); ?>
						<div class="col-lg-4 col-md-6 col-sm-6">
							<div class="service_item">
								<div class="item_icon">
									<?php 
									$service_icon = get_field('service_icon');
									if ($service_icon): ?>
										<img src="<?php echo esc_url($service_icon['url']); ?>" alt="<?php echo esc_attr($service_icon['alt']); ?>">
									<?php else: ?>
										<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_brain.svg" alt="Service Icon">
									<?php endif; ?>
								</div>
								<div class="item_contact">
									<h3 class="item_title"><?php the_title(); ?></h3>
									<p><?php echo wp_trim_words(get_the_content(), 20, '...'); ?></p>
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
					<!-- Fallback Services -->
					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="service_item">
							<div class="item_icon">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_brain.svg" alt="Brain Icon - Talking Minds – Psychotherapist Site Template">
							</div>
							<div class="item_contact">
								<h3 class="item_title">Depression Therapy</h3>
								<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusant doloremqe laudantium.</p>
								<a class="btn-link" href="#"><span class="btn_text">More Info</span> <span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span></a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="service_item">
							<div class="item_icon">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_head_double.svg" alt="Head Double Icon - Talking Minds – Psychotherapist Site Template">
							</div>
							<div class="item_contact">
								<h3 class="item_title">Couples Counseling</h3>
								<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusant doloremqe laudantium.</p>
								<a class="btn-link" href="#"><span class="btn_text">More Info</span> <span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span></a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<div class="service_item">
							<div class="item_icon">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon_head.svg" alt="Brain Icon - Talking Minds – Psychotherapist Site Template">
							</div>
							<div class="item_contact">
								<h3 class="item_title">Relationships</h3>
								<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusant doloremqe laudantium.</p>
								<a class="btn-link" href="#"><span class="btn_text">More Info</span> <span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span></a>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<div class="btn_wrap pb-0 text-center">
				<a class="btn btn-primary" href="<?php echo get_post_type_archive_link('service'); ?>">
					<span class="btn_text" data-text="All Programs">All Programs</span>
					<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
				</a>
			</div>
		</div>
	</section>

	<!-- Gallery Section -->
	<section class="gallery_section section_space_lg pb-0">
		<div class="container">
			<div class="section_heading text-center">
				<h2 class="section_heading_text">
					<?php echo get_field('gallery_section_title') ?: 'Photos from our Classes'; ?>
				</h2>
				<p class="section_heading_description mb-0">
					<?php echo get_field('gallery_section_description') ?: 'Lorem Ipsum is simply dummy text of the printing and typesetting industry'; ?>
				</p>
			</div>
			<div class="zoom-gallery row justify-content-center">
				<?php if (have_rows('gallery_images')): ?>
					<?php while (have_rows('gallery_images')): the_row(); ?>
						<div class="col-lg-4 col-md-6 col-sm-6">
							<?php $gallery_image = get_sub_field('gallery_image'); ?>
							<a class="gallery_item popup_image" href="<?php echo esc_url($gallery_image['url']); ?>">
								<img src="<?php echo esc_url($gallery_image['url']); ?>" alt="<?php echo esc_attr($gallery_image['alt']); ?>">
							</a>
						</div>
					<?php endwhile; ?>
				<?php else: ?>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<a class="gallery_item popup_image" href="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/gallery_image_1-min.jpg">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/gallery_image_1-min.jpg" alt="Talking Minds - Psychotherapist Site Template">
						</a>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<a class="gallery_item popup_image" href="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/gallery_image_2-min.jpg">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/gallery_image_2-min.jpg" alt="Talking Minds - Psychotherapist Site Template">
						</a>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<a class="gallery_item popup_image" href="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/gallery_image_3-min.jpg">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/gallery_image_3-min.jpg" alt="Talking Minds - Psychotherapist Site Template">
						</a>
					</div>
				<?php endif; ?>
			</div>
			<div class="btn_wrap pb-0 text-center">
				<a class="btn btn-primary" href="<?php echo get_field('gallery_button_url') ?: '#'; ?>">
					<span class="btn_text" data-text="<?php echo get_field('gallery_button_text') ?: 'See More Photos'; ?>"><?php echo get_field('gallery_button_text') ?: 'See More Photos'; ?></span>
					<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
				</a>
			</div>
		</div>
	</section>

	<!-- Consultation Form Section -->
	<section class="consultation_section section_space_lg">
		<div class="container">
			<div class="consultation_form bg_primary_light decoration_wrapper">
				<div class="section_heading text-center">
					<h2 class="section_heading_text mb-0">
						<span class="d-md-block">Get your first free</span> online consultation
					</h2>
				</div>
				<div class="row justify-content-center">
					<div class="col-lg-7">
						<form method="post" action="">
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
										<select id="select_therapy" class="form-select" name="therapy" aria-label="Therapy Select Options">
											<option value="">Select Therapy</option>
											<?php
											$services = get_posts(array(
												'post_type' => 'service',
												'numberposts' => -1,
												'post_status' => 'publish'
											));
											foreach($services as $service): ?>
												<option value="<?php echo esc_attr($service->post_title); ?>"><?php echo esc_html($service->post_title); ?></option>
											<?php endforeach; ?>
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
					<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_right_top.svg" alt="Shape Leaf - Talking Minds - Psychotherapist Site Template">
				</div>
				<div class="decoration_item shape_leaf_2">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/images/shapes/shape_leaf_left_bottom.svg" alt="Shape Leaf - Talking Minds - Psychotherapist Site Template">
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
?>