<?php
/**
 * Template for displaying the Services page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package customTheme
 */

get_header();

// Debug: Check if template is loading
// echo "<!-- Services Page Template Loading -->";
?>

<main class="page_content">
	<!-- Page Banner Section -->
	<section class="page_banner decoration_wrapper">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<h1 class="page_title mb-0">
						<?php echo get_field('services_page_title') ?: 'Our Services'; ?>
					</h1>
				</div>
				<div class="col-lg-6">
					<ul class="breadcrumb_nav unordered_list justify-content-md-end justify-content-center">
						<li><a href="<?php echo home_url('/'); ?>">Home</a></li>
						<li><?php echo get_field('services_page_title') ?: 'Services'; ?></li>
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

	<!-- Services Intro Section -->
	<?php if (get_field('services_intro_title') || get_field('services_intro_description')): ?>
		<section class="service_section section_space_lg">
			<div class="container">
				<div class="section_heading text-center">
					<h2 class="section_heading_text">
						<?php echo get_field('services_intro_title') ?: "What I'm Offer"; ?>
					</h2>
					<p class="section_heading_description mb-0">
						<?php echo get_field('services_intro_description') ?: 'Lorem Ipsum is simply dummy text of the printing and typesetting industry'; ?>
					</p>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Services Grid Section -->
	<section class="service_section section_space_lg <?php echo (get_field('services_intro_title') || get_field('services_intro_description')) ? 'pt-0' : 'bg_primary_light'; ?>">
		<div class="container">
			<div class="row justify-content-center">
				<?php
				$services_query = new WP_Query(array(
					'post_type' => 'service',
					'posts_per_page' => -1,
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
		</div>
	</section>

	<!-- CTA Section -->
	<?php if (get_field('services_cta_title') || get_field('services_cta_description')): ?>
		<section class="consultation_section section_space_lg">
			<div class="container">
				<div class="consultation_form bg_primary_light decoration_wrapper">
					<div class="section_heading text-center">
						<h2 class="section_heading_text mb-0">
							<?php echo get_field('services_cta_title') ?: 'Get your first free online consultation'; ?>
						</h2>
						<?php if (get_field('services_cta_description')): ?>
							<p class="section_heading_description">
								<?php echo get_field('services_cta_description'); ?>
							</p>
						<?php endif; ?>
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
											<label for="select_service">Service</label>
											<select id="select_service" class="form-select" name="service" aria-label="Service Select Options">
												<option value="">Select Service</option>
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
											<label for="input_date">Date</label>
											<input id="input_date" class="form-control" type="date" name="date" required>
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
	<?php endif; ?>
</main>

<?php
get_footer();
?>