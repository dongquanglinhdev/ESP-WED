<?php
/**
 * Hero Slider Section
 * 
 * @package ESP_Theme
 */

// Get slides from custom post type
$slides = new WP_Query(array(
    'post_type'      => 'esp_slide',
    'posts_per_page' => 5,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
));
?>

<section id="hero" class="hero-section">
    <div class="hero-slider swiper">
        <div class="swiper-wrapper">
            <?php if ($slides->have_posts()) : ?>
                <?php while ($slides->have_posts()) : $slides->the_post(); ?>
                    <div class="swiper-slide">
                        <div class="hero-slide" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'esp-hero'); ?>');">
                            <div class="hero-overlay"></div>
                            <div class="hero-content">
                                <div class="container">
                                    <h1 class="hero-title"><?php the_title(); ?></h1>
                                    <?php if (get_the_content()) : ?>
                                        <p class="hero-subtitle"><?php echo wp_strip_all_tags(get_the_content()); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <!-- Default Slide if no slides created -->
                <div class="swiper-slide">
                    <div class="hero-slide" style="background-image: url('<?php echo ESP_THEME_URI; ?>/assets/images/hero-default.jpg');">
                        <div class="hero-overlay"></div>
                        <div class="hero-content">
                            <div class="container">
                                <h1 class="hero-title">ESP Logistics Solutions</h1>
                                <p class="hero-subtitle">Giải pháp logistics toàn diện cho doanh nghiệp của bạn</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Navigation -->
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>

        <!-- Pagination -->
        <div class="swiper-pagination"></div>
    </div>
</section>
