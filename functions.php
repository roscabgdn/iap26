<?php 
if ( ! defined( 'IAP_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'IAP_VERSION', '1.0.0' );
}


/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function iap_setup() {
    
    // Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

    // 
    add_theme_support('responsive-embeds');

    add_theme_support('custom-logo');

    /**
    * Let WordPress manage the document title.
    * By adding theme support, we declare that this theme does not use a
    * hard-coded <title> tag in the document head, and expect WordPress to
    * provide it for us.
    */ 

	add_theme_support( 'title-tag' );


    /**
    * Enable support for Post Thumbnails on posts and pages.
    *
    * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
    */
	add_theme_support( 'post-thumbnails' );
	
	add_image_size( 'blog-article-size', 490, 318 );
	add_image_size( 'blog-article-archive', 294, 319 );
	add_image_size( 'blog-detail-size', 1280, 582, $crop = true );
    // add_image_size( 'blog-list-size', 400, 200, array() );

    // This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'header-menu' => esc_html__( 'Header', 'iap' ),
			'footer-menu' => esc_html__( 'Footer', 'iap' ),
			'sidebar-menu' => esc_html__( 'Sidebar', 'iap' ),
		)
	);


    /**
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
}
add_action( 'after_setup_theme', 'iap_setup' );

/*************  ✨ Windsurf Command ⭐  *************/
/*******  e3b31890-2d33-4c30-b471-3fb3fb295838  *******/
function iap26_enqueue_scripts() {
	wp_enqueue_style( 'iap26-reset', get_template_directory_uri() . '/assets/css/reset.css', array(), IAP_VERSION );
	wp_enqueue_style( 'iap26-normalize', get_template_directory_uri() . '/assets/css/normalize.css', array(), IAP_VERSION );
	wp_enqueue_style( 'iap26-style', get_stylesheet_uri(), array(), IAP_VERSION );
}
add_action( 'wp_enqueue_scripts', 'iap26_enqueue_scripts' );


/**
 * Filter the except length to 22 words.
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */
function iap26_custom_excerpt_length( $length ) {
	return 22;
}
add_filter( 'excerpt_length', 'iap26_custom_excerpt_length', 999 );


add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_author()) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif (is_tax()) { //for custom post types
        $title = sprintf(__('%1$s'), single_term_title('', false));
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    }
    return $title;
});
