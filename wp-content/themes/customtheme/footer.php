<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package customTheme
 */

?>

	<footer class="site_footer bg_primary">
		<div class="container">
			<div class="site_footer_content">
				<div class="row align-items-center">
					<div class="col-lg-3">
						<div class="site_logo">
							<?php
							$footer_logo = function_exists('get_field') ? get_field('footer_logo', 'option') : false;
							if ( $footer_logo && is_array($footer_logo) && isset($footer_logo['url']) ) : ?>
								<a class="site_link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
									<img src="<?php echo esc_url($footer_logo['url']); ?>" alt="<?php echo esc_attr($footer_logo['alt'] ?: get_bloginfo('name')); ?>">
								</a>
							<?php elseif ( $footer_logo && is_string($footer_logo) ) : ?>
								<a class="site_link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
									<img src="<?php echo esc_url($footer_logo); ?>" alt="<?php bloginfo( 'name' ); ?>">
								</a>
							<?php elseif ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) :
								the_custom_logo();
							else :
								?>
								<a class="site_link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/images/site_logo/site_logo_white.svg" alt="<?php bloginfo( 'name' ); ?>">
								</a>
								<?php
							endif;
							?>
						</div>
					</div>
					
					<div class="col-lg-6">
						<?php
						wp_nav_menu(
							array(
								'theme_location'  => 'footer',
								'menu_class'      => 'info_list unordered_list justify-content-center',
								'container'       => false,
								'walker'          => new Bootstrap_5_Nav_Walker(),
								'fallback_cb'     => 'wp_bootstrap_footer_navlist_fallback'
							)
						);
						?>
					</div>
					
					<div class="col-lg-3">
						<ul class="social_links unordered_list justify-content-center justify-content-lg-end">
							<?php if (have_rows('footer_social_links', 'option')): ?>
								<?php while (have_rows('footer_social_links', 'option')): the_row(); ?>
								<li>
									<a href="<?php the_sub_field('social_url'); ?>" target="_blank" title="<?php the_sub_field('social_name'); ?>">
										<i class="<?php the_sub_field('social_icon'); ?>"></i>
									</a>
								</li>
								<?php endwhile; ?>
							<?php else: ?>
							<li><a href="#" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
							<li><a href="#" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</div>
			
			<div class="copyright_widget text-center">
				<p class="copyright_text m-0">
					<?php
					$copyright_text = function_exists('get_field') ? get_field('copyright_text', 'option') : '';
					if ($copyright_text) {
						echo esc_html($copyright_text);
					} else {
						echo 'Copyright © <b>' . get_bloginfo('name') . '</b> All rights reserved ' . date('Y');
					}
					?>
				</p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<!-- Template JavaScript Files -->
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/popper.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/bootstrap.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/bootstrap-dropdown-ml-hack.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/cursor.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/slick.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/magnific-popup.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/appear.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/odometer.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/main.min.js"></script>

<!-- Google Analytics -->
<?php $google_analytics = function_exists('get_field') ? get_field('google_analytics_id', 'option') : ''; ?>
<?php if ($google_analytics): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($google_analytics); ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?php echo esc_js($google_analytics); ?>');
</script>
<?php endif; ?>

<?php wp_footer(); ?>

</body>
</html>
