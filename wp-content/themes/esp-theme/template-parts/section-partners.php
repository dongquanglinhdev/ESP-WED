<?php
/**
 * Partners Section
 * 
 * @package ESP_Theme
 */

// Get import/export partners
$import_export_partners = new WP_Query(array(
    'post_type'      => 'esp_partner',
    'posts_per_page' => -1,
    'tax_query'      => array(
        array(
            'taxonomy' => 'partner_category',
            'field'    => 'slug',
            'terms'    => 'xuat-nhap-khau',
        ),
    ),
));

// Get transport partners
$transport_partners = new WP_Query(array(
    'post_type'      => 'esp_partner',
    'posts_per_page' => -1,
    'tax_query'      => array(
        array(
            'taxonomy' => 'partner_category',
            'field'    => 'slug',
            'terms'    => 'van-tai',
        ),
    ),
));

// Get all partners if no categories
$all_partners = new WP_Query(array(
    'post_type'      => 'esp_partner',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
));
?>

<section id="partners" class="partners-section">
    <div class="container">
        <h2 class="section-title text-center">Đối tác tiêu biểu</h2>
        
        <!-- Import/Export Partners -->
        <div class="partners-category">
            <h3 class="partners-subtitle text-center">Dịch vụ thông quan xuất nhập khẩu</h3>
            
            <div class="partners-slider-wrapper">
                <button class="partners-nav partners-prev" data-slider="import-export">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="partners-slider swiper" id="import-export-slider">
                    <div class="swiper-wrapper">
                        <?php if ($import_export_partners->have_posts()) : ?>
                            <?php while ($import_export_partners->have_posts()) : $import_export_partners->the_post(); ?>
                                <div class="swiper-slide">
                                    <div class="partner-item">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('esp-partner'); ?>
                                        <?php endif; ?>
                                        <p class="partner-name"><?php the_title(); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; wp_reset_postdata(); ?>
                        <?php else : ?>
                            <!-- Default partners -->
                            <div class="swiper-slide">
                                <div class="partner-item">
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/partner-placeholder.png" alt="Partner">
                                    <p class="partner-name">Công ty TNHH Xingyun Cloud Việt Nam</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="partner-item">
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/partner-placeholder.png" alt="Partner">
                                    <p class="partner-name">Công ty TNHH Shopee</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="partner-item">
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/partner-placeholder.png" alt="Partner">
                                    <p class="partner-name">Công ty TNHH Thương mại Xuất nhập khẩu Nhất Hào</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <button class="partners-nav partners-next" data-slider="import-export">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Transport Partners -->
        <div class="partners-category">
            <h3 class="partners-subtitle text-center">Vận tải hàng hóa nội địa, quốc tế</h3>
            
            <div class="partners-slider-wrapper">
                <button class="partners-nav partners-prev" data-slider="transport">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="partners-slider swiper" id="transport-slider">
                    <div class="swiper-wrapper">
                        <?php if ($transport_partners->have_posts()) : ?>
                            <?php while ($transport_partners->have_posts()) : $transport_partners->the_post(); ?>
                                <div class="swiper-slide">
                                    <div class="partner-item">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('esp-partner'); ?>
                                        <?php endif; ?>
                                        <p class="partner-name"><?php the_title(); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; wp_reset_postdata(); ?>
                        <?php else : ?>
                            <!-- Default partners -->
                            <div class="swiper-slide">
                                <div class="partner-item">
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/partner-placeholder.png" alt="Partner">
                                    <p class="partner-name">Công ty TNHH Vietfas</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="partner-item">
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/partner-placeholder.png" alt="Partner">
                                    <p class="partner-name">Công ty TNHH Vận tải Aru Việt Nam</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="partner-item">
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/partner-placeholder.png" alt="Partner">
                                    <p class="partner-name">Tổng công ty Chuyển phát nhanh Bưu điện - CTCP</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <button class="partners-nav partners-next" data-slider="transport">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>
