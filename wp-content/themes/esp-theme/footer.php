</main><!-- #main-content -->

<?php
// Get company info from WordPress Customizer
$company_name = get_theme_mod('esp_company_name', 'CÔNG TY CỔ PHẦN TỔNG CÔNG TY ESP');
$company_phone = get_theme_mod('esp_phone', '0362.12.168');
$company_email = get_theme_mod('esp_email', 'info@espcargo.com.vn');
$company_address = get_theme_mod('esp_address', '11 Nguyễn Khánh Toàn, Cầu Giấy, Hà Nội');
$social_facebook = get_theme_mod('esp_facebook', '');
$social_youtube = get_theme_mod('esp_youtube', '');
$social_linkedin = get_theme_mod('esp_linkedin', '');
$social_zalo = get_theme_mod('esp_zalo', '');
?>

<!-- Footer -->
<footer id="site-footer" class="site-footer">
    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                <!-- Company Info -->
                <div class="footer-col footer-company">
                    <div class="footer-logo">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <img src="<?php echo ESP_THEME_URI; ?>/assets/images/logo-white.png" alt="<?php bloginfo('name'); ?>">
                        <?php endif; ?>
                    </div>
                    <p class="company-name"><?php echo esc_html($company_name); ?></p>
                    <div class="company-info">
                        <p><?php echo esc_html($company_address); ?></p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col footer-links">
                    <h4 class="footer-title">Trang chủ</h4>
                    <ul>
                        <li><a href="#">Danh mục</a></li>
                        <li><a href="#">Blog / tin tức</a></li>
                        <li><a href="#">Liên hệ</a></li>
                        <li><a href="#">Chính sách</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="footer-col footer-services">
                    <h4 class="footer-title">Dịch vụ</h4>
                    <ul>
                        <li><a href="#">Dịch vụ kho vận</a></li>
                        <li><a href="#">Dịch vụ vận tải</a></li>
                        <li><a href="#">Dịch vụ hải quan</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="footer-col footer-contact">
                    <h4 class="footer-title">Liên hệ</h4>
                    <ul class="contact-info">
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>H: <?php echo esc_html($company_phone); ?></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>E: <?php echo esc_html($company_email); ?></span>
                        </li>
                    </ul>
                    
                    <!-- Social Links -->
                    <div class="social-links">
                        <?php if ($social_facebook) : ?>
                            <a href="<?php echo esc_url($social_facebook); ?>" target="_blank" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($social_youtube) : ?>
                            <a href="<?php echo esc_url($social_youtube); ?>" target="_blank" aria-label="Youtube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($social_linkedin) : ?>
                            <a href="<?php echo esc_url($social_linkedin); ?>" target="_blank" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p class="copyright">
                Copyright &copy; <?php echo date('Y'); ?> Công ty cổ phần tổng công ty ESP.
            </p>
        </div>
    </div>
</footer>

<!-- Floating Social Buttons -->
<div class="floating-social">
    <?php if (esp_get_option('esp_zalo')) : ?>
        <a href="<?php echo esc_url(esp_get_option('esp_zalo')); ?>" class="floating-btn zalo" target="_blank" aria-label="Zalo">
            <img src="<?php echo ESP_THEME_URI; ?>/assets/images/zalo-icon.png" alt="Zalo">
        </a>
    <?php endif; ?>
    <a href="tel:<?php echo esc_attr(esp_get_option('esp_phone', '0362121668')); ?>" class="floating-btn phone" aria-label="Phone">
        <i class="fas fa-phone"></i>
    </a>
    <a href="#" class="floating-btn messenger" aria-label="Messenger">
        <i class="fab fa-facebook-messenger"></i>
    </a>
</div>

<!-- Back to Top -->
<a href="#" id="back-to-top" class="back-to-top" aria-label="Back to top">
    <i class="fas fa-chevron-up"></i>
</a>

<?php wp_footer(); ?>
</body>
</html>
