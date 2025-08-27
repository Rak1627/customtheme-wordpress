<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package customTheme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	
	<!-- Favicon -->
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/site_logo/favourite_icon.svg">
	
	<!-- Template CSS Files -->
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/fontawesome.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/animate.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/cursor.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/slick.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/slick-theme.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/magnific-popup.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/odometer.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.min.css">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'customtheme' ); ?></a>

	<!-- Back to Top Button -->
	<div class="backtotop">
		<a href="#" class="scroll"><i class="fa-solid fa-arrow-up"></i></a>
	</div>

	<header class="site_header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-3 col-5">
					<div class="site_logo">
						<?php
						$header_logo = function_exists('get_field') ? get_field('header_logo', 'option') : false;
						if ( $header_logo && is_array($header_logo) && isset($header_logo['url']) ) : ?>
							<a class="site_link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
								<img src="<?php echo esc_url($header_logo['url']); ?>" alt="<?php echo esc_attr($header_logo['alt'] ?: get_bloginfo('name')); ?>">
							</a>
						<?php elseif ( $header_logo && is_string($header_logo) ) : ?>
							<a class="site_link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
								<img src="<?php echo esc_url($header_logo); ?>" alt="<?php bloginfo( 'name' ); ?>">
							</a>
						<?php elseif ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) :
							the_custom_logo();
						else :
							?>
							<a class="site_link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/site_logo/site_logo_primary.svg" alt="<?php bloginfo( 'name' ); ?>">
							</a>
							<?php
						endif;
						?>
					</div>
				</div>
				
				<div class="col-lg-6 col-2">
					<nav class="main_menu navbar navbar-expand-lg">
						<div class="main_menu_inner collapse navbar-collapse justify-content-center" id="main_menu_dropdown">
							<?php
							wp_nav_menu(
								array(
									'theme_location'  => 'primary',
									'menu_class'      => 'main_menu_list unordered_list',
									'container'       => false,
									'walker'          => new Bootstrap_5_Nav_Walker(),
									'fallback_cb'     => 'wp_bootstrap_navlist_fallback'
								)
							);
							?>
						</div>
					</nav>
				</div>
				
				<div class="col-lg-3 col-5">
					<ul class="header_btns_group unordered_list justify-content-end">
						<li>
							<button class="mobile_menu_btn" type="button" data-bs-toggle="collapse" data-bs-target="#main_menu_dropdown" aria-expanded="false" aria-label="Toggle navigation">
								<i class="far fa-bars"></i>
							</button>
						</li>
						<li>
							<a class="btn_hotline" href="tel:<?php echo (function_exists('get_field') ? get_field('header_phone_number', 'option') : '') ?: '+1234567890'; ?>">
								<span class="btn_icon"><i class="fa-solid fa-phone"></i></span>
								<span class="btn_text"><?php echo (function_exists('get_field') ? get_field('header_phone_text', 'option') : '') ?: '+1 (234) 567-890'; ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</header>
