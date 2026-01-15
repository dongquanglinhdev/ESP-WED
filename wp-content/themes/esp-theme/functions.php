<?php
/**
 * ESP Theme Functions
 * 
 * @package ESP_Theme
 * @version 1.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define theme constants
define('ESP_THEME_VERSION', '1.0.0');
define('ESP_THEME_DIR', get_template_directory());
define('ESP_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function esp_theme_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');

    // Add custom image sizes
    add_image_size('esp-hero', 1920, 800, true);
    add_image_size('esp-service', 400, 300, true);
    add_image_size('esp-partner', 200, 100, false);
    add_image_size('esp-blog', 400, 250, true);

    // Register Navigation Menus
    register_nav_menus(array(
        'primary'   => __('Primary Menu', 'esp-theme'),
        'footer'    => __('Footer Menu', 'esp-theme'),
        'services'  => __('Services Menu', 'esp-theme'),
    ));

    // Add support for HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Add support for custom background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));

    // Add support for wide alignment (for Gutenberg)
    add_theme_support('align-wide');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'esp_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function esp_theme_scripts() {
    // Google Fonts - Montserrat & Open Sans
    wp_enqueue_style(
        'esp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Font Awesome Icons
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );

    // Swiper CSS (for sliders)
    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css',
        array(),
        '10.0.0'
    );

    // Theme main stylesheet
    wp_enqueue_style(
        'esp-theme-style',
        get_stylesheet_uri(),
        array(),
        ESP_THEME_VERSION
    );

    // Custom CSS
    wp_enqueue_style(
        'esp-custom-style',
        ESP_THEME_URI . '/assets/css/custom.css',
        array('esp-theme-style'),
        ESP_THEME_VERSION
    );

    // Swiper JS
    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
        array(),
        '10.0.0',
        true
    );

    // Theme main script
    wp_enqueue_script(
        'esp-main-script',
        ESP_THEME_URI . '/assets/js/main.js',
        array('jquery', 'swiper'),
        ESP_THEME_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script('esp-main-script', 'espAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('esp_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'esp_theme_scripts');

/**
 * Register Widget Areas
 */
function esp_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Column 1', 'esp-theme'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here for footer column 1.', 'esp-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Column 2', 'esp-theme'),
        'id'            => 'footer-2',
        'description'   => __('Add widgets here for footer column 2.', 'esp-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Column 3', 'esp-theme'),
        'id'            => 'footer-3',
        'description'   => __('Add widgets here for footer column 3.', 'esp-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Sidebar', 'esp-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here for blog sidebar.', 'esp-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'esp_theme_widgets_init');

/**
 * Custom excerpt length
 */
function esp_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'esp_excerpt_length');

/**
 * Custom excerpt more
 */
function esp_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'esp_excerpt_more');

/**
 * Include additional theme files
 */
// Custom Post Types
require_once ESP_THEME_DIR . '/inc/custom-post-types.php';

// Theme Options (Customizer)
require_once ESP_THEME_DIR . '/inc/theme-options.php';

// ACF Custom Fields (if ACF is active)
if (class_exists('ACF')) {
    require_once ESP_THEME_DIR . '/inc/acf-fields.php';
}

/**
 * Helper function to get theme option
 */
function esp_get_option($option_name, $default = '') {
    // First check ACF options
    if (function_exists('get_field')) {
        $acf_value = get_field($option_name, 'option');
        if ($acf_value) {
            return $acf_value;
        }
    }
    // Fallback to customizer
    return get_theme_mod($option_name, $default);
}

/**
 * Add custom body classes
 */
function esp_body_classes($classes) {
    // Add page slug as class
    if (is_singular()) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }

    // Add class if is front page
    if (is_front_page()) {
        $classes[] = 'is-front-page';
    }

    return $classes;
}
add_filter('body_class', 'esp_body_classes');
/**
 * Include Admin Settings Page
 */
require_once ESP_THEME_DIR . '/inc/admin-settings.php';