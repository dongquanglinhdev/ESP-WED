<?php
/**
 * CTA Section
 * 
 * @package ESP_Theme
 */

$cta_title = get_theme_mod('esp_cta_title', 'NHẬN HỖ TRỢ VÀ TƯ VẤN');
$cta_button_text = get_theme_mod('esp_cta_button_text', 'LIÊN HỆ NGAY');
$cta_button_link = get_theme_mod('esp_cta_button_link', '/lien-he');
$cta_bg = ESP_THEME_URI . '/assets/images/cta-bg.jpg';
?>

<section id="cta" class="cta-section" style="background-image: url('<?php echo esc_url($cta_bg); ?>');">
    <div class="cta-overlay"></div>
    <div class="container">
        <div class="cta-content">
            <div class="cta-logo">
                <img src="<?php echo ESP_THEME_URI; ?>/assets/images/logo.png" alt="ESP">
            </div>
            <div class="cta-text">
                <h2 class="cta-title"><?php echo esc_html($cta_title); ?></h2>
                <a href="<?php echo esc_url($cta_button_link); ?>" class="btn btn-cta">
                    <?php echo esc_html($cta_button_text); ?>
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </div>
    </div>
</section>
