<?php
/**
 * customTheme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package customTheme
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function customtheme_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on customTheme, use a find and replace
		* to change 'customtheme' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'customtheme', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in multiple locations.
	register_nav_menus(
		array(
			'primary'    => esc_html__( 'Primary Menu', 'customtheme' ),
			'footer'     => esc_html__( 'Footer Menu', 'customtheme' ),
			'mobile'     => esc_html__( 'Mobile Menu', 'customtheme' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'customtheme_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'customtheme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function customtheme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'customtheme_content_width', 640 );
}
add_action( 'after_setup_theme', 'customtheme_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function customtheme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'customtheme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'customtheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'customtheme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function customtheme_scripts() {
	wp_enqueue_style( 'customtheme-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'customtheme-style', 'rtl', 'replace' );

	wp_enqueue_script( 'customtheme-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'customtheme_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Custom Walker for Bootstrap 5 Navigation Menu
 */
class Bootstrap_5_Nav_Walker extends Walker_Nav_Menu {
	
	function start_lvl(&$output, $depth = 0, $args = null) {
		$indent = str_repeat("\t", $depth);
		$output .= "\n$indent<ul class=\"dropdown-menu\">\n";
	}

	function end_lvl(&$output, $depth = 0, $args = null) {
		$indent = str_repeat("\t", $depth);
		$output .= "$indent</ul>\n";
	}

	function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
		$indent = ($depth) ? str_repeat("\t", $depth) : '';
		
		$classes = empty($item->classes) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;
		
		$class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
		
		$id = apply_filters('nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args);
		$id = $id ? ' id="' . esc_attr($id) . '"' : '';
		
		$has_children = in_array('menu-item-has-children', $classes);
		$dropdown_class = $has_children ? ' dropdown' : '';
		
		$output .= $indent . '<li' . $id . ' class="' . esc_attr($class_names) . $dropdown_class . '">';
		
		$item_output = isset($args->before) ? $args->before : '';
		$item_output .= '<a class="nav-link';
		
		if ($has_children && $depth === 0) {
			$item_output .= ' dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"';
		} else {
			$item_output .= '"';
			$item_output .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';
		}
		
		$item_output .= '>';
		$item_output .= isset($args->link_before) ? $args->link_before : '';
		$item_output .= apply_filters('the_title', $item->title, $item->ID);
		$item_output .= isset($args->link_after) ? $args->link_after : '';
		$item_output .= '</a>';
		$item_output .= isset($args->after) ? $args->after : '';
		
		$output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
	}

	function end_el(&$output, $item, $depth = 0, $args = null) {
		$output .= "</li>\n";
	}
}

/**
 * Fallback function for primary navigation menu
 */
function wp_bootstrap_navlist_fallback() {
	echo '<ul class="main_menu_list unordered_list">';
	echo '<li><a class="nav-link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'customtheme' ) . '</a></li>';
	echo '<li><a class="nav-link" href="#">' . esc_html__( 'About', 'customtheme' ) . '</a></li>';
	echo '<li><a class="nav-link" href="#">' . esc_html__( 'Services', 'customtheme' ) . '</a></li>';
	echo '<li><a class="nav-link" href="#">' . esc_html__( 'Contact', 'customtheme' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Advanced Custom Fields (ACF) Support Functions
 */

// Check if ACF is active
if( function_exists('acf_add_options_page') ) {
	
	// Add theme options page
	acf_add_options_page(array(
		'page_title' 	=> 'Theme General Settings',
		'menu_title'	=> 'Theme Options',
		'menu_slug' 	=> 'theme-general-settings',
		'capability'	=> 'edit_posts',
		'icon_url'		=> 'dashicons-admin-customizer',
	));
	
	// Add sub options pages
	acf_add_options_sub_page(array(
		'page_title' 	=> 'Header Settings',
		'menu_title'	=> 'Header',
		'parent_slug'	=> 'theme-general-settings',
		'position'		=> 10,
	));
	
	acf_add_options_sub_page(array(
		'page_title' 	=> 'Footer Settings',
		'menu_title'	=> 'Footer',
		'parent_slug'	=> 'theme-general-settings',
		'position'		=> 20,
	));
}

/**
 * Helper function to get ACF field with fallback
 */
function get_theme_field($field_name, $post_id = null, $default = '') {
	if (function_exists('get_field')) {
		$value = get_field($field_name, $post_id);
		return $value ? $value : $default;
	}
	return $default;
}

/**
 * Helper function to display ACF field with fallback
 */
function the_theme_field($field_name, $post_id = null, $default = '') {
	echo get_theme_field($field_name, $post_id, $default);
}

/**
 * Helper function to get ACF options field with fallback
 */
function get_theme_option($field_name, $default = '') {
	if (function_exists('get_field')) {
		$value = get_field($field_name, 'option');
		return $value ? $value : $default;
	}
	return $default;
}

/**
 * Helper function to display ACF options field with fallback
 */
function the_theme_option($field_name, $default = '') {
	echo get_theme_option($field_name, $default);
}

/**
 * Helper function to check if ACF repeater has rows
 */
function has_theme_repeater($field_name, $post_id = null) {
	if (function_exists('have_rows')) {
		return have_rows($field_name, $post_id);
	}
	return false;
}

/**
 * Helper function to get ACF image field with fallback
 */
function get_theme_image($field_name, $post_id = null, $size = 'full', $default_url = '') {
	if (function_exists('get_field')) {
		$image = get_field($field_name, $post_id);
		if ($image) {
			if (is_array($image)) {
				return isset($image['sizes'][$size]) ? $image['sizes'][$size] : $image['url'];
			} else {
				return wp_get_attachment_image_url($image, $size);
			}
		}
	}
	return $default_url;
}

/**
 * Helper function to display ACF image field
 */
function the_theme_image($field_name, $post_id = null, $size = 'full', $alt = '', $class = '', $default_url = '') {
	$image_url = get_theme_image($field_name, $post_id, $size, $default_url);
	if ($image_url) {
		$alt_text = $alt ? $alt : get_bloginfo('name');
		$css_class = $class ? ' class="' . esc_attr($class) . '"' : '';
		echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($alt_text) . '"' . $css_class . '>';
	}
}

/**
 * Fallback function for footer navigation menu
 */
function wp_bootstrap_footer_navlist_fallback() {
	echo '<ul class="info_list unordered_list justify-content-center">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '"><span class="info_icon"><i class="fa-solid fa-circle"></i></span><span class="info_text">' . esc_html__( 'Home', 'customtheme' ) . '</span></a></li>';
	echo '<li><a href="#"><span class="info_icon"><i class="fa-solid fa-circle"></i></span><span class="info_text">' . esc_html__( 'About', 'customtheme' ) . '</span></a></li>';
	echo '<li><a href="#"><span class="info_icon"><i class="fa-solid fa-circle"></i></span><span class="info_text">' . esc_html__( 'Services', 'customtheme' ) . '</span></a></li>';
	echo '<li><a href="#"><span class="info_icon"><i class="fa-solid fa-circle"></i></span><span class="info_text">' . esc_html__( 'Blog', 'customtheme' ) . '</span></a></li>';
	echo '<li><a href="#"><span class="info_icon"><i class="fa-solid fa-circle"></i></span><span class="info_text">' . esc_html__( 'Contact', 'customtheme' ) . '</span></a></li>';
	echo '</ul>';
}

/**
 * Register Custom Post Types
 */
function register_custom_post_types() {
	
	// Testimonials Post Type
	register_post_type('testimonial', array(
		'labels' => array(
			'name'               => __('Testimonials', 'customtheme'),
			'singular_name'      => __('Testimonial', 'customtheme'),
			'menu_name'          => __('Testimonials', 'customtheme'),
			'add_new'            => __('Add New', 'customtheme'),
			'add_new_item'       => __('Add New Testimonial', 'customtheme'),
			'edit_item'          => __('Edit Testimonial', 'customtheme'),
			'new_item'           => __('New Testimonial', 'customtheme'),
			'view_item'          => __('View Testimonial', 'customtheme'),
			'search_items'       => __('Search Testimonials', 'customtheme'),
			'not_found'          => __('No testimonials found', 'customtheme'),
			'not_found_in_trash' => __('No testimonials found in trash', 'customtheme'),
		),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,
		'query_var'           => true,
		'rewrite'             => array('slug' => 'testimonials'),
		'capability_type'     => 'post',
		'has_archive'         => true,
		'hierarchical'        => false,
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-format-quote',
		'supports'            => array('title', 'editor', 'thumbnail', 'excerpt'),
		'show_in_customizer'  => true,
	));
	
	// Articles Post Type
	register_post_type('article', array(
		'labels' => array(
			'name'               => __('Articles', 'customtheme'),
			'singular_name'      => __('Article', 'customtheme'),
			'menu_name'          => __('Articles', 'customtheme'),
			'add_new'            => __('Add New', 'customtheme'),
			'add_new_item'       => __('Add New Article', 'customtheme'),
			'edit_item'          => __('Edit Article', 'customtheme'),
			'new_item'           => __('New Article', 'customtheme'),
			'view_item'          => __('View Article', 'customtheme'),
			'search_items'       => __('Search Articles', 'customtheme'),
			'not_found'          => __('No articles found', 'customtheme'),
			'not_found_in_trash' => __('No articles found in trash', 'customtheme'),
		),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,
		'query_var'           => true,
		'rewrite'             => array('slug' => 'articles'),
		'capability_type'     => 'post',
		'has_archive'         => true,
		'hierarchical'        => false,
		'menu_position'       => 21,
		'menu_icon'           => 'dashicons-admin-page',
		'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'comments', 'author', 'custom-fields'),
		'show_in_customizer'  => true,
		'taxonomies'          => array('category', 'post_tag'),
	));
	
	// Services Post Type
	register_post_type('service', array(
		'labels' => array(
			'name'               => __('Services', 'customtheme'),
			'singular_name'      => __('Service', 'customtheme'),
			'menu_name'          => __('Services', 'customtheme'),
			'add_new'            => __('Add New', 'customtheme'),
			'add_new_item'       => __('Add New Service', 'customtheme'),
			'edit_item'          => __('Edit Service', 'customtheme'),
			'new_item'           => __('New Service', 'customtheme'),
			'view_item'          => __('View Service', 'customtheme'),
			'search_items'       => __('Search Services', 'customtheme'),
			'not_found'          => __('No services found', 'customtheme'),
			'not_found_in_trash' => __('No services found in trash', 'customtheme'),
		),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,
		'query_var'           => true,
		'rewrite'             => array('slug' => 'services'),
		'capability_type'     => 'post',
		'has_archive'         => true,
		'hierarchical'        => false,
		'menu_position'       => 22,
		'menu_icon'           => 'dashicons-admin-tools',
		'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
		'show_in_customizer'  => true,
	));

	// Certificates Post Type
	register_post_type('certificate', array(
		'labels' => array(
			'name'               => __('Certificates', 'customtheme'),
			'singular_name'      => __('Certificate', 'customtheme'),
			'menu_name'          => __('Certificates', 'customtheme'),
			'add_new'            => __('Add New', 'customtheme'),
			'add_new_item'       => __('Add New Certificate', 'customtheme'),
			'edit_item'          => __('Edit Certificate', 'customtheme'),
			'new_item'           => __('New Certificate', 'customtheme'),
			'view_item'          => __('View Certificate', 'customtheme'),
			'search_items'       => __('Search Certificates', 'customtheme'),
			'not_found'          => __('No certificates found', 'customtheme'),
			'not_found_in_trash' => __('No certificates found in trash', 'customtheme'),
		),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,
		'query_var'           => true,
		'rewrite'             => array('slug' => 'certificates'),
		'capability_type'     => 'post',
		'has_archive'         => true,
		'hierarchical'        => false,
		'menu_position'       => 23,
		'menu_icon'           => 'dashicons-awards',
		'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
		'show_in_customizer'  => true,
	));
	
}
add_action('init', 'register_custom_post_types');

/**
 * Register Custom Page Templates
 */
function add_custom_page_templates( $templates ) {
    $templates['page-about.php'] = 'About Page Template';
    $templates['page-blog.php'] = 'Blog Page Template';
    $templates['page-services.php'] = 'Services Page Template';
    $templates['page-contact.php'] = 'Contact Page Template';
    $templates['page-gallery.php'] = 'Gallery Page Template';
    $templates['page-team.php'] = 'Team Page Template';
    $templates['page-faq.php'] = 'FAQ Page Template';
    return $templates;
}
add_filter( 'theme_page_templates', 'add_custom_page_templates' );

function load_custom_page_templates( $template ) {
    global $post;
    
    if ( is_page() && $post ) {
        $page_template = get_page_template_slug( $post->ID );
        
        // Debug info
        error_log('Template slug: ' . $page_template);
        error_log('Post ID: ' . $post->ID);
        
        // Define template mappings
        $template_files = array(
            'page-about.php' => 'page-about.php',
            'page-blog.php' => 'page-blog.php',
            'page-services.php' => 'page-services.php',
            'page-contact.php' => 'page-contact.php',
            'page-gallery.php' => 'page-gallery.php',
            'page-team.php' => 'page-team.php',
            'page-faq.php' => 'page-faq.php'
        );
        
        if ( isset( $template_files[$page_template] ) ) {
            $custom_template = get_template_directory() . '/' . $template_files[$page_template];
            if ( file_exists( $custom_template ) ) {
                error_log('Loading template: ' . $custom_template);
                return $custom_template;
            }
        }
        
        // Fallback for slug-based templates
        $page_slug = $post->post_name;
        if ( $page_slug === 'services' ) {
            $services_template = get_template_directory() . '/page-services.php';
            if ( file_exists( $services_template ) ) {
                return $services_template;
            }
        }
    }
    
    return $template;
}
add_filter( 'template_include', 'load_custom_page_templates' );

/**
 * Blog Post Views Functions
 */
function get_post_views($post_id) {
    $count_key = 'post_views_count';
    $count = get_post_meta($post_id, $count_key, true);
    if ($count == '') {
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
        return '0';
    }
    return $count;
}

function set_post_views($post_id) {
    $count_key = 'post_views_count';
    $count = get_post_meta($post_id, $count_key, true);
    if ($count == '') {
        $count = 0;
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
    } else {
        $count++;
        update_post_meta($post_id, $count_key, $count);
    }
}

/**
 * Get Related Posts by Category and Tags
 */
function get_related_posts($post_id, $number_posts = 3) {
    $post = get_post($post_id);
    $categories = wp_get_post_categories($post_id);
    $tags = wp_get_post_tags($post_id);
    
    $query_args = array(
        'posts_per_page' => $number_posts,
        'post_status' => 'publish',
        'post__not_in' => array($post_id),
        'orderby' => 'rand'
    );
    
    // Try to get posts from same categories first
    if (!empty($categories)) {
        $query_args['category__in'] = $categories;
        $related_posts = new WP_Query($query_args);
        
        if ($related_posts->have_posts()) {
            return $related_posts;
        }
    }
    
    // If no posts from categories, try tags
    if (!empty($tags)) {
        unset($query_args['category__in']);
        $tag_ids = array();
        foreach ($tags as $tag) {
            $tag_ids[] = $tag->term_id;
        }
        $query_args['tag__in'] = $tag_ids;
        $related_posts = new WP_Query($query_args);
        
        if ($related_posts->have_posts()) {
            return $related_posts;
        }
    }
    
    // If still no posts, get latest posts
    unset($query_args['tag__in']);
    $query_args['orderby'] = 'date';
    $query_args['order'] = 'DESC';
    
    return new WP_Query($query_args);
}

/**
 * Custom Comments Template Styling
 */
function custom_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class('comment_item'); ?> id="comment-<?php comment_ID(); ?>">
        <div class="comment_item">
            <div class="author_box">
                <div class="author_box_image">
                    <?php echo get_avatar($comment, 60); ?>
                </div>
                <div class="author_box_content">
                    <h3 class="author_box_name"><?php comment_author(); ?></h3>
                    <span class="comment_post_date"><?php echo human_time_diff(get_comment_time('U'), current_time('timestamp')) . ' ago'; ?></span>
                </div>
            </div>
            <p class="mb-md-0"><?php comment_text(); ?></p>
            <div class="comment_reply">
                <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => 3, 'reply_text' => '<span class="btn_icon"><i class="fa-solid fa-reply"></i></span><span class="btn_text">Reply</span>'))); ?>
            </div>
        </div>
    <?php
}

/**
 * Custom Comment Form Fields
 */
function custom_comment_form_fields($fields) {
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    
    $fields['author'] = '<div class="col-md-6"><div class="form-group"><label for="author">Name' . ($req ? ' *' : '') . '</label><input id="author" class="form-control" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" placeholder="Your name" ' . ($req ? 'required' : '') . '></div></div>';
    
    $fields['email'] = '<div class="col-md-6"><div class="form-group"><label for="email">Email' . ($req ? ' *' : '') . '</label><input id="email" class="form-control" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" placeholder="Your email" ' . ($req ? 'required' : '') . '></div></div>';
    
    unset($fields['url']);
    
    return $fields;
}
add_filter('comment_form_default_fields', 'custom_comment_form_fields');

/**
 * Custom Comment Form
 */
function custom_comment_form($args) {
    $args['comment_field'] = '<div class="col-12"><div class="form-group mb-4"><label for="comment">Comment *</label><textarea id="comment" class="form-control" name="comment" placeholder="Your message" required></textarea></div>';
    
    $args['submit_button'] = '<button type="submit" class="btn btn-primary"><span class="btn_text" data-text="Post Comment">Post Comment</span><span class="btn_icon"><i class="fa-solid fa-arrow-up-right"></i></span></button></div>';
    
    $args['title_reply'] = '<h3 class="comment_area_title">Leave a comment</h3>';
    $args['format'] = 'html5';
    $args['comment_notes_before'] = '';
    $args['comment_notes_after'] = '';
    
    return $args;
}
add_filter('comment_form_defaults', 'custom_comment_form');

/**
 * Font Awesome Icon Picker Function
 */
function get_fontawesome_icons() {
    return array(
        // Solid Icons
        'fa-solid fa-home' => 'Home',
        'fa-solid fa-user' => 'User',
        'fa-solid fa-phone' => 'Phone',
        'fa-solid fa-envelope' => 'Envelope',
        'fa-solid fa-location-dot' => 'Location',
        'fa-solid fa-calendar' => 'Calendar',
        'fa-solid fa-clock' => 'Clock',
        'fa-solid fa-heart' => 'Heart',
        'fa-solid fa-star' => 'Star',
        'fa-solid fa-check' => 'Check',
        'fa-solid fa-times' => 'Times',
        'fa-solid fa-plus' => 'Plus',
        'fa-solid fa-minus' => 'Minus',
        'fa-solid fa-arrow-right' => 'Arrow Right',
        'fa-solid fa-arrow-left' => 'Arrow Left',
        'fa-solid fa-arrow-up' => 'Arrow Up',
        'fa-solid fa-arrow-down' => 'Arrow Down',
        'fa-solid fa-play' => 'Play',
        'fa-solid fa-pause' => 'Pause',
        'fa-solid fa-stop' => 'Stop',
        'fa-solid fa-search' => 'Search',
        'fa-solid fa-download' => 'Download',
        'fa-solid fa-upload' => 'Upload',
        'fa-solid fa-share' => 'Share',
        'fa-solid fa-edit' => 'Edit',
        'fa-solid fa-trash' => 'Trash',
        'fa-solid fa-save' => 'Save',
        'fa-solid fa-print' => 'Print',
        'fa-solid fa-eye' => 'Eye',
        'fa-solid fa-eye-slash' => 'Eye Slash',
        'fa-solid fa-lock' => 'Lock',
        'fa-solid fa-unlock' => 'Unlock',
        'fa-solid fa-key' => 'Key',
        'fa-solid fa-shield-alt' => 'Shield',
        'fa-solid fa-cog' => 'Settings',
        'fa-solid fa-bell' => 'Bell',
        'fa-solid fa-comment' => 'Comment',
        'fa-solid fa-comments' => 'Comments',
        'fa-solid fa-thumbs-up' => 'Thumbs Up',
        'fa-solid fa-thumbs-down' => 'Thumbs Down',
        'fa-solid fa-lightbulb' => 'Lightbulb',
        'fa-solid fa-gift' => 'Gift',
        'fa-solid fa-shopping-cart' => 'Shopping Cart',
        'fa-solid fa-credit-card' => 'Credit Card',
        'fa-solid fa-money-bill' => 'Money',
        'fa-solid fa-chart-bar' => 'Chart Bar',
        'fa-solid fa-chart-pie' => 'Chart Pie',
        'fa-solid fa-chart-line' => 'Chart Line',
        'fa-solid fa-database' => 'Database',
        'fa-solid fa-server' => 'Server',
        'fa-solid fa-cloud' => 'Cloud',
        'fa-solid fa-wifi' => 'WiFi',
        'fa-solid fa-mobile-alt' => 'Mobile',
        'fa-solid fa-laptop' => 'Laptop',
        'fa-solid fa-desktop' => 'Desktop',
        'fa-solid fa-tablet' => 'Tablet',
        'fa-solid fa-camera' => 'Camera',
        'fa-solid fa-video' => 'Video',
        'fa-solid fa-music' => 'Music',
        'fa-solid fa-headphones' => 'Headphones',
        'fa-solid fa-microphone' => 'Microphone',
        'fa-solid fa-volume-up' => 'Volume Up',
        'fa-solid fa-volume-down' => 'Volume Down',
        'fa-solid fa-volume-mute' => 'Volume Mute',
        
        // Medical/Health Icons
        'fa-solid fa-user-md' => 'Doctor',
        'fa-solid fa-stethoscope' => 'Stethoscope',
        'fa-solid fa-heartbeat' => 'Heartbeat',
        'fa-solid fa-pills' => 'Pills',
        'fa-solid fa-syringe' => 'Syringe',
        'fa-solid fa-hospital' => 'Hospital',
        'fa-solid fa-ambulance' => 'Ambulance',
        'fa-solid fa-first-aid' => 'First Aid',
        'fa-solid fa-wheelchair' => 'Wheelchair',
        'fa-solid fa-brain' => 'Brain',
        'fa-solid fa-hand-holding-heart' => 'Care',
        
        // Business Icons
        'fa-solid fa-briefcase' => 'Briefcase',
        'fa-solid fa-building' => 'Building',
        'fa-solid fa-handshake' => 'Handshake',
        'fa-solid fa-award' => 'Award',
        'fa-solid fa-trophy' => 'Trophy',
        'fa-solid fa-medal' => 'Medal',
        'fa-solid fa-certificate' => 'Certificate',
        'fa-solid fa-graduation-cap' => 'Education',
        
        // Social Icons
        'fa-brands fa-facebook-f' => 'Facebook',
        'fa-brands fa-twitter' => 'Twitter',
        'fa-brands fa-instagram' => 'Instagram',
        'fa-brands fa-linkedin' => 'LinkedIn',
        'fa-brands fa-youtube' => 'YouTube',
        'fa-brands fa-whatsapp' => 'WhatsApp',
        'fa-brands fa-telegram' => 'Telegram',
        'fa-brands fa-pinterest' => 'Pinterest',
        'fa-brands fa-tiktok' => 'TikTok',
        'fa-brands fa-snapchat' => 'Snapchat',
    );
}

/**
 * Custom Author Biography Fields using ACF
 */
if (function_exists('acf_add_local_field_group')):
    acf_add_local_field_group(array(
        'key' => 'group_author_fields',
        'title' => 'Author Information',
        'fields' => array(
            array(
                'key' => 'field_author_designation',
                'label' => 'Professional Designation',
                'name' => 'author_designation',
                'type' => 'text',
                'instructions' => 'Enter professional title (e.g., "Licensed Mental Health Counselor")',
                'placeholder' => 'Practicing psychologist, Psy. D',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'user_form',
                    'operator' => '==',
                    'value' => 'edit',
                ),
            ),
        ),
    ));

    // Service Icons Field Group
    acf_add_local_field_group(array(
        'key' => 'group_service_fields',
        'title' => 'Service Settings',
        'fields' => array(
            array(
                'key' => 'field_service_icon',
                'label' => 'Service Icon',
                'name' => 'service_icon_class',
                'type' => 'select',
                'instructions' => 'Choose a Font Awesome icon for this service',
                'choices' => get_fontawesome_icons(),
                'default_value' => 'fa-solid fa-brain',
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 1,
                'ajax' => 0,
                'return_format' => 'value',
                'placeholder' => 'Select an icon',
            ),
            array(
                'key' => 'field_service_excerpt',
                'label' => 'Short Description',
                'name' => 'service_excerpt',
                'type' => 'textarea',
                'instructions' => 'Brief description of the service (optional)',
                'rows' => 3,
                'maxlength' => 200,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'service',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ));

    // Header Settings Field Group
    acf_add_local_field_group(array(
        'key' => 'group_header_settings',
        'title' => 'Header Settings',
        'fields' => array(
            array(
                'key' => 'field_header_logo',
                'label' => 'Header Logo',
                'name' => 'header_logo',
                'type' => 'image',
                'instructions' => 'Upload logo for header (recommended size: 200x60px)',
                'return_format' => 'array',
                'preview_size' => 'thumbnail',
                'library' => 'all',
            ),
            array(
                'key' => 'field_header_phone',
                'label' => 'Phone Number',
                'name' => 'header_phone_number',
                'type' => 'text',
                'instructions' => 'Phone number for header (e.g., +1234567890)',
                'placeholder' => '+1 (234) 567-890',
            ),
            array(
                'key' => 'field_header_phone_text',
                'label' => 'Phone Display Text',
                'name' => 'header_phone_text',
                'type' => 'text',
                'instructions' => 'Text to display with phone number',
                'placeholder' => '+1 (234) 567-890',
            ),
            array(
                'key' => 'field_header_social_links',
                'label' => 'Header Social Links',
                'name' => 'header_social_links',
                'type' => 'repeater',
                'instructions' => 'Add social media links for header',
                'layout' => 'table',
                'button_label' => 'Add Social Link',
                'sub_fields' => array(
                    array(
                        'key' => 'field_header_social_name',
                        'label' => 'Platform',
                        'name' => 'social_name',
                        'type' => 'text',
                        'placeholder' => 'e.g., Facebook',
                        'wrapper' => array('width' => '25'),
                    ),
                    array(
                        'key' => 'field_header_social_icon',
                        'label' => 'Icon',
                        'name' => 'social_icon',
                        'type' => 'select',
                        'choices' => array_filter(get_fontawesome_icons(), function($key) {
                            return strpos($key, 'fa-brands') !== false;
                        }, ARRAY_FILTER_USE_KEY),
                        'default_value' => 'fa-brands fa-facebook-f',
                        'ui' => 1,
                        'wrapper' => array('width' => '35'),
                    ),
                    array(
                        'key' => 'field_header_social_url',
                        'label' => 'URL',
                        'name' => 'social_url',
                        'type' => 'url',
                        'placeholder' => 'https://facebook.com/yourpage',
                        'wrapper' => array('width' => '40'),
                    ),
                ),
                'min' => 0,
                'max' => 6,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'acf-options-header',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
    ));

    // Footer Settings Field Group
    acf_add_local_field_group(array(
        'key' => 'group_footer_settings',
        'title' => 'Footer Settings',
        'fields' => array(
            array(
                'key' => 'field_footer_logo',
                'label' => 'Footer Logo',
                'name' => 'footer_logo',
                'type' => 'image',
                'instructions' => 'Upload logo for footer (white version recommended)',
                'return_format' => 'array',
                'preview_size' => 'thumbnail',
                'library' => 'all',
            ),
            array(
                'key' => 'field_copyright_text',
                'label' => 'Copyright Text',
                'name' => 'copyright_text',
                'type' => 'text',
                'instructions' => 'Copyright text for footer',
                'placeholder' => 'Copyright © Your Site Name All rights reserved 2024',
            ),
            array(
                'key' => 'field_footer_social_links',
                'label' => 'Footer Social Links',
                'name' => 'footer_social_links',
                'type' => 'repeater',
                'instructions' => 'Add social media links for footer',
                'layout' => 'table',
                'button_label' => 'Add Social Link',
                'sub_fields' => array(
                    array(
                        'key' => 'field_footer_social_name',
                        'label' => 'Platform',
                        'name' => 'social_name',
                        'type' => 'text',
                        'placeholder' => 'e.g., Facebook',
                        'wrapper' => array('width' => '25'),
                    ),
                    array(
                        'key' => 'field_footer_social_icon',
                        'label' => 'Icon',
                        'name' => 'social_icon',
                        'type' => 'select',
                        'choices' => array_filter(get_fontawesome_icons(), function($key) {
                            return strpos($key, 'fa-brands') !== false;
                        }, ARRAY_FILTER_USE_KEY),
                        'default_value' => 'fa-brands fa-facebook-f',
                        'ui' => 1,
                        'wrapper' => array('width' => '35'),
                    ),
                    array(
                        'key' => 'field_footer_social_url',
                        'label' => 'URL',
                        'name' => 'social_url',
                        'type' => 'url',
                        'placeholder' => 'https://facebook.com/yourpage',
                        'wrapper' => array('width' => '40'),
                    ),
                ),
                'min' => 0,
                'max' => 8,
            ),
            array(
                'key' => 'field_google_analytics',
                'label' => 'Google Analytics ID',
                'name' => 'google_analytics_id',
                'type' => 'text',
                'instructions' => 'Enter Google Analytics tracking ID (e.g., G-XXXXXXXXXX)',
                'placeholder' => 'G-XXXXXXXXXX',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'acf-options-footer',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
    ));
endif;

