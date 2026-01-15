<?php
/**
 * Theme Options - WordPress Customizer
 * 
 * @package ESP_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Customizer Settings
 */
function esp_customize_register($wp_customize) {
    
    // ========================================
    // ESP Theme Options Panel
    // ========================================
    $wp_customize->add_panel('esp_theme_options', array(
        'title'       => __('ESP Theme Options', 'esp-theme'),
        'description' => __('Cấu hình theme ESP', 'esp-theme'),
        'priority'    => 30,
    ));

    // ========================================
    // Company Info Section
    // ========================================
    $wp_customize->add_section('esp_company_info', array(
        'title'    => __('Thông tin công ty', 'esp-theme'),
        'panel'    => 'esp_theme_options',
        'priority' => 10,
    ));

    // Company Name
    $wp_customize->add_setting('esp_company_name', array(
        'default'           => 'CÔNG TY CỔ PHẦN TỔNG CÔNG TY ESP',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_company_name', array(
        'label'   => __('Tên công ty', 'esp-theme'),
        'section' => 'esp_company_info',
        'type'    => 'text',
    ));

    // Address
    $wp_customize->add_setting('esp_address', array(
        'default'           => '11 Nguyễn Khánh Toàn, Cầu Giấy, Hà Nội',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_address', array(
        'label'   => __('Địa chỉ', 'esp-theme'),
        'section' => 'esp_company_info',
        'type'    => 'textarea',
    ));

    // Phone
    $wp_customize->add_setting('esp_phone', array(
        'default'           => '0362.12.168',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_phone', array(
        'label'   => __('Số điện thoại', 'esp-theme'),
        'section' => 'esp_company_info',
        'type'    => 'text',
    ));

    // Email
    $wp_customize->add_setting('esp_email', array(
        'default'           => 'info@espcargo.com.vn',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('esp_email', array(
        'label'   => __('Email', 'esp-theme'),
        'section' => 'esp_company_info',
        'type'    => 'email',
    ));

    // ========================================
    // Social Media Section
    // ========================================
    $wp_customize->add_section('esp_social_media', array(
        'title'    => __('Mạng xã hội', 'esp-theme'),
        'panel'    => 'esp_theme_options',
        'priority' => 20,
    ));

    // Facebook
    $wp_customize->add_setting('esp_facebook', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('esp_facebook', array(
        'label'   => __('Facebook URL', 'esp-theme'),
        'section' => 'esp_social_media',
        'type'    => 'url',
    ));

    // Youtube
    $wp_customize->add_setting('esp_youtube', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('esp_youtube', array(
        'label'   => __('Youtube URL', 'esp-theme'),
        'section' => 'esp_social_media',
        'type'    => 'url',
    ));

    // LinkedIn
    $wp_customize->add_setting('esp_linkedin', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('esp_linkedin', array(
        'label'   => __('LinkedIn URL', 'esp-theme'),
        'section' => 'esp_social_media',
        'type'    => 'url',
    ));

    // Zalo
    $wp_customize->add_setting('esp_zalo', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('esp_zalo', array(
        'label'   => __('Zalo URL', 'esp-theme'),
        'section' => 'esp_social_media',
        'type'    => 'url',
    ));

    // ========================================
    // Hero Section
    // ========================================
    $wp_customize->add_section('esp_hero_section', array(
        'title'    => __('Hero Section', 'esp-theme'),
        'panel'    => 'esp_theme_options',
        'priority' => 30,
    ));

    // Hero Title
    $wp_customize->add_setting('esp_hero_title', array(
        'default'           => 'ESP Logistics Solutions',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_hero_title', array(
        'label'   => __('Hero Title', 'esp-theme'),
        'section' => 'esp_hero_section',
        'type'    => 'text',
    ));

    // ========================================
    // Introduction Section
    // ========================================
    $wp_customize->add_section('esp_intro_section', array(
        'title'    => __('Giới thiệu Section', 'esp-theme'),
        'panel'    => 'esp_theme_options',
        'priority' => 40,
    ));

    // Intro Title
    $wp_customize->add_setting('esp_intro_title', array(
        'default'           => 'Giới thiệu',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_intro_title', array(
        'label'   => __('Tiêu đề', 'esp-theme'),
        'section' => 'esp_intro_section',
        'type'    => 'text',
    ));

    // Intro Subtitle
    $wp_customize->add_setting('esp_intro_subtitle', array(
        'default'           => 'ESP là doanh nghiệp hoạt động chuyên sâu trong lĩnh vực Logistics,',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_intro_subtitle', array(
        'label'   => __('Phụ đề', 'esp-theme'),
        'section' => 'esp_intro_section',
        'type'    => 'text',
    ));

    // Intro Description
    $wp_customize->add_setting('esp_intro_description', array(
        'default'           => 'cung cấp các dịch vụ trọn gói từ khai báo hải quan, thông quan hàng hóa, vận chuyển hàng không nội địa – quốc tế đến dịch vụ kho bãi và quản lý chuỗi cung ứng.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('esp_intro_description', array(
        'label'   => __('Mô tả', 'esp-theme'),
        'section' => 'esp_intro_section',
        'type'    => 'textarea',
    ));

    // Intro Video URL
    $wp_customize->add_setting('esp_intro_video', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('esp_intro_video', array(
        'label'   => __('Video URL (YouTube)', 'esp-theme'),
        'section' => 'esp_intro_section',
        'type'    => 'url',
    ));

    // Intro Image
    $wp_customize->add_setting('esp_intro_image', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'esp_intro_image', array(
        'label'     => __('Hình ảnh', 'esp-theme'),
        'section'   => 'esp_intro_section',
        'mime_type' => 'image',
    )));

    // ========================================
    // CTA Section
    // ========================================
    $wp_customize->add_section('esp_cta_section', array(
        'title'    => __('CTA Section', 'esp-theme'),
        'panel'    => 'esp_theme_options',
        'priority' => 50,
    ));

    // CTA Title
    $wp_customize->add_setting('esp_cta_title', array(
        'default'           => 'NHẬN HỖ TRỢ VÀ TƯ VẤN',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_cta_title', array(
        'label'   => __('Tiêu đề CTA', 'esp-theme'),
        'section' => 'esp_cta_section',
        'type'    => 'text',
    ));

    // CTA Button Text
    $wp_customize->add_setting('esp_cta_button_text', array(
        'default'           => 'LIÊN HỆ NGAY',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('esp_cta_button_text', array(
        'label'   => __('Text nút CTA', 'esp-theme'),
        'section' => 'esp_cta_section',
        'type'    => 'text',
    ));

    // CTA Button Link
    $wp_customize->add_setting('esp_cta_button_link', array(
        'default'           => '/lien-he',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('esp_cta_button_link', array(
        'label'   => __('Link nút CTA', 'esp-theme'),
        'section' => 'esp_cta_section',
        'type'    => 'url',
    ));

    // CTA Background Image
    $wp_customize->add_setting('esp_cta_bg_image', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'esp_cta_bg_image', array(
        'label'     => __('Hình nền CTA', 'esp-theme'),
        'section'   => 'esp_cta_section',
        'mime_type' => 'image',
    )));
}
add_action('customize_register', 'esp_customize_register');

/**
 * Output custom CSS from customizer
 */
function esp_customizer_css() {
    ?>
    <style type="text/css">
        :root {
            --esp-primary: #c17f24;
            --esp-primary-dark: #a06a1c;
            --esp-secondary: #8B4513;
            --esp-dark: #333333;
            --esp-light: #f5f5f5;
            --esp-white: #ffffff;
        }
    </style>
    <?php
}
add_action('wp_head', 'esp_customizer_css');
