<?php
/**
 * ESP Theme Admin Settings Page
 * 
 * @package ESP_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Admin Menu
 */
function esp_add_admin_menu() {
    add_menu_page(
        'ESP Settings',
        'ESP Settings',
        'manage_options',
        'esp-settings',
        'esp_settings_page',
        'dashicons-building',
        30
    );
}
add_action('admin_menu', 'esp_add_admin_menu');

/**
 * Register Settings
 */
function esp_register_settings() {
    // Company Info
    register_setting('esp_settings_group', 'esp_company_name');
    register_setting('esp_settings_group', 'esp_company_phone');
    register_setting('esp_settings_group', 'esp_company_email');
    register_setting('esp_settings_group', 'esp_company_address');
    
    // Social Media
    register_setting('esp_settings_group', 'esp_social_facebook');
    register_setting('esp_settings_group', 'esp_social_youtube');
    register_setting('esp_settings_group', 'esp_social_linkedin');
    register_setting('esp_settings_group', 'esp_social_zalo');
    
    // Intro Section
    register_setting('esp_settings_group', 'esp_intro_title');
    register_setting('esp_settings_group', 'esp_intro_subtitle');
    register_setting('esp_settings_group', 'esp_intro_description');
    register_setting('esp_settings_group', 'esp_intro_video');
    register_setting('esp_settings_group', 'esp_intro_image');
    
    // CTA Section
    register_setting('esp_settings_group', 'esp_cta_title');
    register_setting('esp_settings_group', 'esp_cta_button_text');
    register_setting('esp_settings_group', 'esp_cta_button_link');
}
add_action('admin_init', 'esp_register_settings');

/**
 * Settings Page HTML
 */
function esp_settings_page() {
    ?>
    <div class="wrap">
        <h1>ESP Theme Settings</h1>
        
        <style>
            .esp-settings-tabs { margin: 20px 0; border-bottom: 1px solid #ccc; }
            .esp-settings-tabs a { display: inline-block; padding: 10px 20px; text-decoration: none; border: 1px solid #ccc; border-bottom: none; margin-right: 5px; background: #f1f1f1; }
            .esp-settings-tabs a.active { background: #fff; font-weight: bold; }
            .esp-tab-content { display: none; padding: 20px; background: #fff; border: 1px solid #ccc; border-top: none; }
            .esp-tab-content.active { display: block; }
            .esp-field { margin-bottom: 20px; }
            .esp-field label { display: block; font-weight: bold; margin-bottom: 5px; }
            .esp-field input[type="text"], 
            .esp-field input[type="url"], 
            .esp-field input[type="email"],
            .esp-field textarea { width: 100%; max-width: 500px; }
            .esp-field textarea { height: 100px; }
            .esp-field .description { color: #666; font-size: 12px; margin-top: 5px; }
            .esp-image-preview { max-width: 300px; margin-top: 10px; }
            .esp-image-preview img { max-width: 100%; height: auto; }
        </style>

        <form method="post" action="options.php">
            <?php settings_fields('esp_settings_group'); ?>
            
            <div class="esp-settings-tabs">
                <a href="#tab-company" class="active">Thông tin Công ty</a>
                <a href="#tab-social">Social Media</a>
                <a href="#tab-intro">Section Giới thiệu</a>
                <a href="#tab-cta">Section CTA</a>
            </div>

            <!-- Tab: Company Info -->
            <div id="tab-company" class="esp-tab-content active">
                <h2>Thông tin Công ty</h2>
                
                <div class="esp-field">
                    <label for="esp_company_name">Tên công ty</label>
                    <input type="text" id="esp_company_name" name="esp_company_name" 
                           value="<?php echo esc_attr(get_option('esp_company_name', 'CÔNG TY CỔ PHẦN TỔNG CÔNG TY ESP')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_company_phone">Số điện thoại</label>
                    <input type="text" id="esp_company_phone" name="esp_company_phone" 
                           value="<?php echo esc_attr(get_option('esp_company_phone', '0362.12.168')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_company_email">Email</label>
                    <input type="email" id="esp_company_email" name="esp_company_email" 
                           value="<?php echo esc_attr(get_option('esp_company_email', 'info@espcargo.com.vn')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_company_address">Địa chỉ</label>
                    <textarea id="esp_company_address" name="esp_company_address"><?php echo esc_textarea(get_option('esp_company_address', '11 Nguyễn Khánh Toàn, Cầu Giấy, Hà Nội')); ?></textarea>
                </div>
            </div>

            <!-- Tab: Social Media -->
            <div id="tab-social" class="esp-tab-content">
                <h2>Social Media</h2>
                
                <div class="esp-field">
                    <label for="esp_social_facebook">Facebook URL</label>
                    <input type="url" id="esp_social_facebook" name="esp_social_facebook" 
                           value="<?php echo esc_attr(get_option('esp_social_facebook')); ?>"
                           placeholder="https://facebook.com/...">
                </div>
                
                <div class="esp-field">
                    <label for="esp_social_youtube">YouTube URL</label>
                    <input type="url" id="esp_social_youtube" name="esp_social_youtube" 
                           value="<?php echo esc_attr(get_option('esp_social_youtube')); ?>"
                           placeholder="https://youtube.com/...">
                </div>
                
                <div class="esp-field">
                    <label for="esp_social_linkedin">LinkedIn URL</label>
                    <input type="url" id="esp_social_linkedin" name="esp_social_linkedin" 
                           value="<?php echo esc_attr(get_option('esp_social_linkedin')); ?>"
                           placeholder="https://linkedin.com/...">
                </div>
                
                <div class="esp-field">
                    <label for="esp_social_zalo">Zalo URL</label>
                    <input type="url" id="esp_social_zalo" name="esp_social_zalo" 
                           value="<?php echo esc_attr(get_option('esp_social_zalo')); ?>"
                           placeholder="https://zalo.me/...">
                </div>
            </div>

            <!-- Tab: Intro Section -->
            <div id="tab-intro" class="esp-tab-content">
                <h2>Section Giới thiệu (Trang chủ)</h2>
                
                <div class="esp-field">
                    <label for="esp_intro_title">Tiêu đề</label>
                    <input type="text" id="esp_intro_title" name="esp_intro_title" 
                           value="<?php echo esc_attr(get_option('esp_intro_title', 'Giới thiệu')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_intro_subtitle">Phụ đề</label>
                    <input type="text" id="esp_intro_subtitle" name="esp_intro_subtitle" 
                           value="<?php echo esc_attr(get_option('esp_intro_subtitle', 'ESP là doanh nghiệp hoạt động chuyên sâu trong lĩnh vực Logistics,')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_intro_description">Mô tả</label>
                    <textarea id="esp_intro_description" name="esp_intro_description"><?php echo esc_textarea(get_option('esp_intro_description', 'cung cấp các dịch vụ trọn gói từ khai báo hải quan, thông quan hàng hóa, vận chuyển hàng không nội địa – quốc tế đến dịch vụ kho bãi và quản lý chuỗi cung ứng.')); ?></textarea>
                </div>
                
                <div class="esp-field">
                    <label for="esp_intro_video">🎬 Video YouTube URL</label>
                    <input type="url" id="esp_intro_video" name="esp_intro_video" 
                           value="<?php echo esc_attr(get_option('esp_intro_video')); ?>"
                           placeholder="https://www.youtube.com/watch?v=...">
                    <p class="description">Nhập link YouTube để hiển thị video thay vì ảnh. Ví dụ: https://www.youtube.com/watch?v=w1y0gZRtemQ</p>
                </div>
                
                <div class="esp-field">
                    <label for="esp_intro_image">Hình ảnh (nếu không dùng video)</label>
                    <input type="text" id="esp_intro_image" name="esp_intro_image" 
                           value="<?php echo esc_attr(get_option('esp_intro_image')); ?>"
                           placeholder="URL hình ảnh">
                    <button type="button" class="button esp-upload-btn" data-target="esp_intro_image">Chọn ảnh</button>
                    <div class="esp-image-preview">
                        <?php if (get_option('esp_intro_image')) : ?>
                            <img src="<?php echo esc_url(get_option('esp_intro_image')); ?>" alt="Preview">
                        <?php endif; ?>
                    </div>
                    <p class="description">Ảnh sẽ hiển thị khi không có video YouTube</p>
                </div>
            </div>

            <!-- Tab: CTA Section -->
            <div id="tab-cta" class="esp-tab-content">
                <h2>Section CTA (Trang chủ)</h2>
                
                <div class="esp-field">
                    <label for="esp_cta_title">Tiêu đề CTA</label>
                    <input type="text" id="esp_cta_title" name="esp_cta_title" 
                           value="<?php echo esc_attr(get_option('esp_cta_title', 'NHẬN HỖ TRỢ VÀ TƯ VẤN')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_cta_button_text">Text nút</label>
                    <input type="text" id="esp_cta_button_text" name="esp_cta_button_text" 
                           value="<?php echo esc_attr(get_option('esp_cta_button_text', 'LIÊN HỆ NGAY')); ?>">
                </div>
                
                <div class="esp-field">
                    <label for="esp_cta_button_link">Link nút</label>
                    <input type="url" id="esp_cta_button_link" name="esp_cta_button_link" 
                           value="<?php echo esc_attr(get_option('esp_cta_button_link', '/lien-he')); ?>"
                           placeholder="/lien-he hoặc https://...">
                </div>
            </div>

            <?php submit_button('Lưu thay đổi'); ?>
        </form>
    </div>

    <script>
    jQuery(document).ready(function($) {
        // Tab switching
        $('.esp-settings-tabs a').on('click', function(e) {
            e.preventDefault();
            var target = $(this).attr('href');
            
            $('.esp-settings-tabs a').removeClass('active');
            $(this).addClass('active');
            
            $('.esp-tab-content').removeClass('active');
            $(target).addClass('active');
        });

        // Media uploader
        $('.esp-upload-btn').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            var targetInput = $('#' + button.data('target'));
            var preview = button.siblings('.esp-image-preview');

            var frame = wp.media({
                title: 'Chọn hình ảnh',
                button: { text: 'Sử dụng ảnh này' },
                multiple: false
            });

            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.url);
                preview.html('<img src="' + attachment.url + '" alt="Preview">');
            });

            frame.open();
        });
    });
    </script>
    <?php
}

/**
 * Enqueue media uploader
 */
function esp_admin_scripts($hook) {
    if ($hook === 'toplevel_page_esp-settings') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'esp_admin_scripts');
