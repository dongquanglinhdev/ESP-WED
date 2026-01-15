<?php
/**
 * Introduction Section
 * 
 * @package ESP_Theme
 */

// Get values from WordPress Customizer (theme_mod)
$intro_title = get_theme_mod('esp_intro_title', 'Giới thiệu');
$intro_subtitle = get_theme_mod('esp_intro_subtitle', 'ESP là doanh nghiệp hoạt động chuyên sâu trong lĩnh vực Logistics,');
$intro_description = get_theme_mod('esp_intro_description', 'cung cấp các dịch vụ trọn gói từ khai báo hải quan, thông quan hàng hóa, vận chuyển hàng không nội địa – quốc tế đến dịch vụ kho bãi và quản lý chuỗi cung ứng.');
$intro_video = get_theme_mod('esp_intro_video', '');
$intro_image_id = get_theme_mod('esp_intro_image', '');

// Lấy URL ảnh từ ID (vì Customizer Media Control lưu ID, không phải URL)
$intro_image = $intro_image_id ? wp_get_attachment_image_url($intro_image_id, 'large') : '';

// Fallback image nếu không có cả video và ảnh
$default_image = ESP_THEME_URI . '/assets/images/intro-default.jpg';

// Convert YouTube URL to embed URL
$youtube_embed = '';
if (!empty($intro_video)) {
    // Extract video ID from various YouTube URL formats
    $video_id = '';
    if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $intro_video, $matches)) {
        $video_id = $matches[1];
    } elseif (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $intro_video, $matches)) {
        $video_id = $matches[1];
    } elseif (preg_match('/youtu\.be\/([^\&\?\/]+)/', $intro_video, $matches)) {
        $video_id = $matches[1];
    }
    
    if ($video_id) {
        $youtube_embed = 'https://www.youtube.com/embed/' . $video_id;
    }
}

// Xác định ảnh hiển thị (nếu không có video)
$display_image = !empty($intro_image) ? $intro_image : $default_image;
?>

<section id="intro" class="intro-section">
    <div class="container">
        <div class="intro-grid">
            <!-- Text Content -->
            <div class="intro-content">
                <h2 class="section-title"><?php echo esc_html($intro_title); ?></h2>
                <h3 class="intro-subtitle"><?php echo esc_html($intro_subtitle); ?></h3>
                <p class="intro-description"><?php echo wp_kses_post($intro_description); ?></p>
            </div>

            <!-- Video/Image -->
            <div class="intro-media">
                <div class="media-wrapper">
                    <?php if (!empty($youtube_embed)) : ?>
                        <!-- Ưu tiên hiển thị Video YouTube nếu có -->
                        <div class="video-embed">
                            <iframe 
                                src="<?php echo esc_url($youtube_embed); ?>" 
                                title="<?php echo esc_attr($intro_title); ?>"
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen>
                            </iframe>
                        </div>
                    <?php else : ?>
                        <!-- Hiển thị ảnh nếu không có video -->
                        <img src="<?php echo esc_url($display_image); ?>" alt="<?php echo esc_attr($intro_title); ?>">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
