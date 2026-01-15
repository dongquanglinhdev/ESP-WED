<?php
/**
 * Custom Post Types for ESP Theme
 * 
 * @package ESP_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Types
 */
function esp_register_post_types() {
    
    // Services Post Type
    register_post_type('esp_service', array(
        'labels' => array(
            'name'               => __('Dịch vụ', 'esp-theme'),
            'singular_name'      => __('Dịch vụ', 'esp-theme'),
            'add_new'            => __('Thêm mới', 'esp-theme'),
            'add_new_item'       => __('Thêm dịch vụ mới', 'esp-theme'),
            'edit_item'          => __('Sửa dịch vụ', 'esp-theme'),
            'new_item'           => __('Dịch vụ mới', 'esp-theme'),
            'view_item'          => __('Xem dịch vụ', 'esp-theme'),
            'search_items'       => __('Tìm dịch vụ', 'esp-theme'),
            'not_found'          => __('Không tìm thấy', 'esp-theme'),
            'not_found_in_trash' => __('Không có trong thùng rác', 'esp-theme'),
            'menu_name'          => __('Dịch vụ', 'esp-theme'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'dich-vu'),
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'           => 'dashicons-clipboard',
        'show_in_rest'        => true,
    ));

    // Partners Post Type
    register_post_type('esp_partner', array(
        'labels' => array(
            'name'               => __('Đối tác', 'esp-theme'),
            'singular_name'      => __('Đối tác', 'esp-theme'),
            'add_new'            => __('Thêm mới', 'esp-theme'),
            'add_new_item'       => __('Thêm đối tác mới', 'esp-theme'),
            'edit_item'          => __('Sửa đối tác', 'esp-theme'),
            'new_item'           => __('Đối tác mới', 'esp-theme'),
            'view_item'          => __('Xem đối tác', 'esp-theme'),
            'search_items'       => __('Tìm đối tác', 'esp-theme'),
            'not_found'          => __('Không tìm thấy', 'esp-theme'),
            'not_found_in_trash' => __('Không có trong thùng rác', 'esp-theme'),
            'menu_name'          => __('Đối tác', 'esp-theme'),
        ),
        'public'              => true,
        'has_archive'         => false,
        'rewrite'             => array('slug' => 'doi-tac'),
        'supports'            => array('title', 'thumbnail'),
        'menu_icon'           => 'dashicons-groups',
        'show_in_rest'        => true,
    ));

    // Slides Post Type (for Hero Slider)
    register_post_type('esp_slide', array(
        'labels' => array(
            'name'               => __('Slides', 'esp-theme'),
            'singular_name'      => __('Slide', 'esp-theme'),
            'add_new'            => __('Thêm mới', 'esp-theme'),
            'add_new_item'       => __('Thêm slide mới', 'esp-theme'),
            'edit_item'          => __('Sửa slide', 'esp-theme'),
            'new_item'           => __('Slide mới', 'esp-theme'),
            'view_item'          => __('Xem slide', 'esp-theme'),
            'search_items'       => __('Tìm slide', 'esp-theme'),
            'not_found'          => __('Không tìm thấy', 'esp-theme'),
            'not_found_in_trash' => __('Không có trong thùng rác', 'esp-theme'),
            'menu_name'          => __('Hero Slides', 'esp-theme'),
        ),
        'public'              => true,
        'has_archive'         => false,
        'rewrite'             => array('slug' => 'slide'),
        'supports'            => array('title', 'thumbnail'),
        'menu_icon'           => 'dashicons-images-alt2',
        'show_in_rest'        => true,
    ));
}
add_action('init', 'esp_register_post_types');

/**
 * Register Custom Taxonomies
 */
function esp_register_taxonomies() {
    
    // Service Categories
    register_taxonomy('service_category', 'esp_service', array(
        'labels' => array(
            'name'              => __('Danh mục dịch vụ', 'esp-theme'),
            'singular_name'     => __('Danh mục', 'esp-theme'),
            'search_items'      => __('Tìm danh mục', 'esp-theme'),
            'all_items'         => __('Tất cả danh mục', 'esp-theme'),
            'edit_item'         => __('Sửa danh mục', 'esp-theme'),
            'update_item'       => __('Cập nhật danh mục', 'esp-theme'),
            'add_new_item'      => __('Thêm danh mục mới', 'esp-theme'),
            'new_item_name'     => __('Tên danh mục mới', 'esp-theme'),
            'menu_name'         => __('Danh mục', 'esp-theme'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'rewrite'           => array('slug' => 'danh-muc-dich-vu'),
        'show_in_rest'      => true,
    ));

    // Partner Categories
    register_taxonomy('partner_category', 'esp_partner', array(
        'labels' => array(
            'name'              => __('Loại đối tác', 'esp-theme'),
            'singular_name'     => __('Loại', 'esp-theme'),
            'search_items'      => __('Tìm loại', 'esp-theme'),
            'all_items'         => __('Tất cả loại', 'esp-theme'),
            'edit_item'         => __('Sửa loại', 'esp-theme'),
            'update_item'       => __('Cập nhật loại', 'esp-theme'),
            'add_new_item'      => __('Thêm loại mới', 'esp-theme'),
            'new_item_name'     => __('Tên loại mới', 'esp-theme'),
            'menu_name'         => __('Loại đối tác', 'esp-theme'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'rewrite'           => array('slug' => 'loai-doi-tac'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'esp_register_taxonomies');

/**
 * Flush rewrite rules on theme activation
 */
function esp_rewrite_flush() {
    esp_register_post_types();
    esp_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'esp_rewrite_flush');
