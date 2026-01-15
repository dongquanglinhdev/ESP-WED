<?php
/**
 * ACF Custom Fields Registration
 * 
 * @package ESP_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

// Check if ACF is active
if (!function_exists('acf_add_local_field_group')) {
    return;
}

/**
 * Register ACF Field Groups
 */
add_action('acf/init', 'esp_register_acf_fields');

function esp_register_acf_fields() {
    
    // ========================================
    // Hero Slides Fields
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_hero_slides',
        'title' => 'Thông tin Slide',
        'fields' => array(
            array(
                'key' => 'field_slide_subtitle',
                'label' => 'Phụ đề',
                'name' => 'slide_subtitle',
                'type' => 'text',
                'instructions' => 'Phụ đề hiển thị dưới tiêu đề chính',
                'placeholder' => 'Giải pháp logistics toàn diện...',
            ),
            array(
                'key' => 'field_slide_button_text',
                'label' => 'Text nút CTA',
                'name' => 'slide_button_text',
                'type' => 'text',
                'placeholder' => 'Tìm hiểu thêm',
            ),
            array(
                'key' => 'field_slide_button_link',
                'label' => 'Link nút CTA',
                'name' => 'slide_button_link',
                'type' => 'url',
                'placeholder' => 'https://',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'esp_slide',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
    ));

    // ========================================
    // Services Fields
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_services',
        'title' => 'Chi tiết Dịch vụ',
        'fields' => array(
            array(
                'key' => 'field_service_icon',
                'label' => 'Icon (Font Awesome)',
                'name' => 'service_icon',
                'type' => 'text',
                'instructions' => 'Nhập tên icon Font Awesome. VD: warehouse, truck, file-alt',
                'placeholder' => 'warehouse',
            ),
            array(
                'key' => 'field_service_short_desc',
                'label' => 'Mô tả ngắn',
                'name' => 'service_short_desc',
                'type' => 'textarea',
                'instructions' => 'Mô tả ngắn hiển thị trên trang chủ (tối đa 100 ký tự)',
                'maxlength' => 100,
                'rows' => 2,
            ),
            array(
                'key' => 'field_service_features',
                'label' => 'Tính năng nổi bật',
                'name' => 'service_features',
                'type' => 'repeater',
                'instructions' => 'Thêm các tính năng của dịch vụ',
                'min' => 0,
                'max' => 10,
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key' => 'field_feature_text',
                        'label' => 'Tính năng',
                        'name' => 'feature_text',
                        'type' => 'text',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'esp_service',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
    ));

    // ========================================
    // Partners Fields
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_partners',
        'title' => 'Thông tin Đối tác',
        'fields' => array(
            array(
                'key' => 'field_partner_website',
                'label' => 'Website',
                'name' => 'partner_website',
                'type' => 'url',
                'placeholder' => 'https://',
            ),
            array(
                'key' => 'field_partner_description',
                'label' => 'Mô tả',
                'name' => 'partner_description',
                'type' => 'textarea',
                'rows' => 2,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'esp_partner',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'side',
        'style' => 'default',
    ));

    // ========================================
    // Page - Giới thiệu Fields
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_about_page',
        'title' => 'Thông tin Giới thiệu',
        'fields' => array(
            array(
                'key' => 'field_about_video',
                'label' => 'Video YouTube',
                'name' => 'about_video',
                'type' => 'url',
                'instructions' => 'Nhập link YouTube video giới thiệu',
            ),
            array(
                'key' => 'field_about_stats',
                'label' => 'Thống kê',
                'name' => 'about_stats',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key' => 'field_stat_number',
                        'label' => 'Số',
                        'name' => 'stat_number',
                        'type' => 'text',
                        'wrapper' => array('width' => '30'),
                    ),
                    array(
                        'key' => 'field_stat_label',
                        'label' => 'Nhãn',
                        'name' => 'stat_label',
                        'type' => 'text',
                        'wrapper' => array('width' => '70'),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'default',
                ),
                array(
                    'param' => 'post',
                    'operator' => '==',
                    'value' => 'about', // Will match page with slug 'about'
                ),
            ),
        ),
    ));

    // ========================================
    // Lợi thế cạnh tranh - Theme Options
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_advantages',
        'title' => 'Lợi thế cạnh tranh',
        'fields' => array(
            array(
                'key' => 'field_advantages_list',
                'label' => 'Danh sách lợi thế',
                'name' => 'advantages_list',
                'type' => 'repeater',
                'instructions' => 'Thêm các lợi thế cạnh tranh của công ty',
                'min' => 1,
                'max' => 10,
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_advantage_icon',
                        'label' => 'Icon',
                        'name' => 'advantage_icon',
                        'type' => 'text',
                        'instructions' => 'Font Awesome icon name (vd: warehouse, clock, cogs)',
                        'wrapper' => array('width' => '30'),
                    ),
                    array(
                        'key' => 'field_advantage_title',
                        'label' => 'Tiêu đề',
                        'name' => 'advantage_title',
                        'type' => 'text',
                        'wrapper' => array('width' => '70'),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'esp-theme-settings',
                ),
            ),
        ),
    ));
}

/**
 * Add ACF Options Page
 */
add_action('acf/init', 'esp_acf_options_page');

function esp_acf_options_page() {
    if (function_exists('acf_add_options_page')) {
        
        // Main Options Page
        acf_add_options_page(array(
            'page_title'    => 'ESP Theme Settings',
            'menu_title'    => 'ESP Settings',
            'menu_slug'     => 'esp-theme-settings',
            'capability'    => 'edit_posts',
            'redirect'      => false,
            'icon_url'      => 'dashicons-admin-generic',
            'position'      => 30,
        ));

        // Sub Pages
        acf_add_options_sub_page(array(
            'page_title'    => 'Thông tin Công ty',
            'menu_title'    => 'Thông tin Công ty',
            'parent_slug'   => 'esp-theme-settings',
        ));

        acf_add_options_sub_page(array(
            'page_title'    => 'Trang chủ Settings',
            'menu_title'    => 'Trang chủ',
            'parent_slug'   => 'esp-theme-settings',
        ));

        acf_add_options_sub_page(array(
            'page_title'    => 'Social Media',
            'menu_title'    => 'Social Media',
            'parent_slug'   => 'esp-theme-settings',
        ));
    }
}

/**
 * Register Company Info Fields
 */
add_action('acf/init', 'esp_register_company_fields');

function esp_register_company_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Company Information
    acf_add_local_field_group(array(
        'key' => 'group_company_info',
        'title' => 'Thông tin Công ty',
        'fields' => array(
            array(
                'key' => 'field_company_name',
                'label' => 'Tên công ty',
                'name' => 'company_name',
                'type' => 'text',
                'default_value' => 'CÔNG TY CỔ PHẦN TỔNG CÔNG TY ESP',
            ),
            array(
                'key' => 'field_company_slogan',
                'label' => 'Slogan',
                'name' => 'company_slogan',
                'type' => 'text',
                'default_value' => 'E-cargo Services Provider',
            ),
            array(
                'key' => 'field_company_phone',
                'label' => 'Số điện thoại',
                'name' => 'company_phone',
                'type' => 'text',
                'default_value' => '0362.12.168',
            ),
            array(
                'key' => 'field_company_email',
                'label' => 'Email',
                'name' => 'company_email',
                'type' => 'email',
                'default_value' => 'info@espcargo.com.vn',
            ),
            array(
                'key' => 'field_company_address_hq',
                'label' => 'Địa chỉ HQ',
                'name' => 'company_address_hq',
                'type' => 'textarea',
                'rows' => 2,
                'default_value' => '11 Nguyễn Khánh Toàn, Cầu Giấy, Hà Nội',
            ),
            array(
                'key' => 'field_company_address_north',
                'label' => 'Địa chỉ Miền Bắc',
                'name' => 'company_address_north',
                'type' => 'text',
                'default_value' => 'Tòa nhà NT5 Sân bay quốc tế Nội Bài',
            ),
            array(
                'key' => 'field_company_address_central',
                'label' => 'Địa chỉ Miền Trung',
                'name' => 'company_address_central',
                'type' => 'text',
            ),
            array(
                'key' => 'field_company_address_south',
                'label' => 'Địa chỉ Miền Nam',
                'name' => 'company_address_south',
                'type' => 'text',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'acf-options-thong-tin-cong-ty',
                ),
            ),
        ),
    ));

    // Social Media
    acf_add_local_field_group(array(
        'key' => 'group_social_media',
        'title' => 'Social Media Links',
        'fields' => array(
            array(
                'key' => 'field_social_facebook',
                'label' => 'Facebook',
                'name' => 'social_facebook',
                'type' => 'url',
            ),
            array(
                'key' => 'field_social_youtube',
                'label' => 'YouTube',
                'name' => 'social_youtube',
                'type' => 'url',
            ),
            array(
                'key' => 'field_social_linkedin',
                'label' => 'LinkedIn',
                'name' => 'social_linkedin',
                'type' => 'url',
            ),
            array(
                'key' => 'field_social_zalo',
                'label' => 'Zalo',
                'name' => 'social_zalo',
                'type' => 'url',
            ),
            array(
                'key' => 'field_social_messenger',
                'label' => 'Messenger',
                'name' => 'social_messenger',
                'type' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'acf-options-social-media',
                ),
            ),
        ),
    ));

    // Homepage Settings
    acf_add_local_field_group(array(
        'key' => 'group_homepage_settings',
        'title' => 'Cài đặt Trang chủ',
        'fields' => array(
            // Intro Section
            array(
                'key' => 'field_intro_tab',
                'label' => 'Giới thiệu',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_intro_title',
                'label' => 'Tiêu đề',
                'name' => 'intro_title',
                'type' => 'text',
                'default_value' => 'Giới thiệu',
            ),
            array(
                'key' => 'field_intro_subtitle',
                'label' => 'Phụ đề',
                'name' => 'intro_subtitle',
                'type' => 'text',
                'default_value' => 'ESP là doanh nghiệp hoạt động chuyên sâu trong lĩnh vực Logistics,',
            ),
            array(
                'key' => 'field_intro_description',
                'label' => 'Mô tả',
                'name' => 'intro_description',
                'type' => 'textarea',
                'default_value' => 'cung cấp các dịch vụ trọn gói từ khai báo hải quan, thông quan hàng hóa, vận chuyển hàng không nội địa – quốc tế đến dịch vụ kho bãi và quản lý chuỗi cung ứng.',
            ),
            array(
                'key' => 'field_intro_image',
                'label' => 'Hình ảnh',
                'name' => 'intro_image',
                'type' => 'image',
                'return_format' => 'url',
            ),
            array(
                'key' => 'field_intro_video',
                'label' => 'Video URL (YouTube)',
                'name' => 'intro_video',
                'type' => 'url',
            ),
            
            // CTA Section
            array(
                'key' => 'field_cta_tab',
                'label' => 'CTA Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_cta_title',
                'label' => 'Tiêu đề CTA',
                'name' => 'cta_title',
                'type' => 'text',
                'default_value' => 'NHẬN HỖ TRỢ VÀ TƯ VẤN',
            ),
            array(
                'key' => 'field_cta_button_text',
                'label' => 'Text nút',
                'name' => 'cta_button_text',
                'type' => 'text',
                'default_value' => 'LIÊN HỆ NGAY',
            ),
            array(
                'key' => 'field_cta_button_link',
                'label' => 'Link nút',
                'name' => 'cta_button_link',
                'type' => 'url',
            ),
            array(
                'key' => 'field_cta_background',
                'label' => 'Hình nền',
                'name' => 'cta_background',
                'type' => 'image',
                'return_format' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'acf-options-trang-chu',
                ),
            ),
        ),
    ));
}
