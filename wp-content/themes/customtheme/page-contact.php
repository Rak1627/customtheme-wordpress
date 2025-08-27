<?php
/**
 * Template for displaying the Contact page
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
						<?php echo get_field('contact_page_title') ?: 'Contact Us'; ?>
					</h1>
				</div>
				<div class="col-lg-6">
					<ul class="breadcrumb_nav unordered_list justify-content-md-end justify-content-center">
						<li><a href="<?php echo home_url('/'); ?>">Home</a></li>
						<li><?php echo get_field('contact_page_title') ?: 'Contact'; ?></li>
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

	<!-- Contact Info Section -->
	<section class="contact_section section_space_lg">
		<div class="container">
			<div class="row">
				<div class="col-lg-4">
					<div class="contact_info_item">
						<div class="contact_info_icon">
							<i class="fa-solid fa-location-dot"></i>
						</div>
						<div class="contact_info_content">
							<h3 class="contact_info_title">Address</h3>
							<p class="mb-0">
								<?php echo get_field('contact_address') ?: '123 Main Street, City, State 12345'; ?>
							</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="contact_info_item">
						<div class="contact_info_icon">
							<i class="fa-solid fa-phone"></i>
						</div>
						<div class="contact_info_content">
							<h3 class="contact_info_title">Phone</h3>
							<p class="mb-0">
								<a href="tel:<?php echo get_field('contact_phone') ?: '+1234567890'; ?>">
									<?php echo get_field('contact_phone') ?: '+1 (234) 567-890'; ?>
								</a>
							</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="contact_info_item">
						<div class="contact_info_icon">
							<i class="fa-solid fa-envelope"></i>
						</div>
						<div class="contact_info_content">
							<h3 class="contact_info_title">Email</h3>
							<p class="mb-0">
								<a href="mailto:<?php echo get_field('contact_email') ?: 'info@example.com'; ?>">
									<?php echo get_field('contact_email') ?: 'info@example.com'; ?>
								</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Contact Form Section -->
	<section class="contact_form_section section_space_lg bg_primary_light">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 mx-auto">
					<div class="section_heading text-center mb-5">
						<h2 class="section_heading_text">
							<?php echo get_field('contact_form_title') ?: 'Get In Touch'; ?>
						</h2>
						<p class="section_heading_description mb-0">
							<?php echo get_field('contact_form_description') ?: 'Send us a message and we will get back to you as soon as possible.'; ?>
						</p>
					</div>
					<form method="post" action="" class="contact_form">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="contact_name">Full Name</label>
									<input id="contact_name" class="form-control" type="text" name="name" placeholder="Your Full Name" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="contact_email">Email Address</label>
									<input id="contact_email" class="form-control" type="email" name="email" placeholder="Your Email Address" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="contact_phone">Phone Number</label>
									<input id="contact_phone" class="form-control" type="tel" name="phone" placeholder="Your Phone Number">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="contact_subject">Subject</label>
									<input id="contact_subject" class="form-control" type="text" name="subject" placeholder="Message Subject" required>
								</div>
							</div>
							<div class="col-12">
								<div class="form-group">
									<label for="contact_message">Message</label>
									<textarea id="contact_message" class="form-control" name="message" rows="5" placeholder="Your Message" required></textarea>
								</div>
							</div>
							<div class="col-12 text-center">
								<button type="submit" class="btn btn-primary">
									<span class="btn_text" data-text="Send Message">Send Message</span>
									<span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>

	<!-- Map Section -->
	<?php if (get_field('contact_map_embed')): ?>
		<section class="map_section">
			<div class="container-fluid p-0">
				<div class="map_container">
					<?php echo get_field('contact_map_embed'); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Working Hours Section -->
	<?php if (have_rows('working_hours')): ?>
		<section class="working_hours_section section_space_lg">
			<div class="container">
				<div class="section_heading text-center">
					<h2 class="section_heading_text">
						<?php echo get_field('working_hours_title') ?: 'Working Hours'; ?>
					</h2>
					<p class="section_heading_description mb-0">
						<?php echo get_field('working_hours_description') ?: 'Our clinic is open during the following hours'; ?>
					</p>
				</div>
				<div class="row justify-content-center">
					<div class="col-lg-8">
						<div class="working_hours_list">
							<?php while (have_rows('working_hours')): the_row(); ?>
								<div class="working_hours_item">
									<div class="day">
										<?php the_sub_field('day'); ?>
									</div>
									<div class="time">
										<?php the_sub_field('time'); ?>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
?>