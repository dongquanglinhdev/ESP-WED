<?php
/**
 * Services Section
 * 
 * @package ESP_Theme
 */

// Get services from custom post type
$services = new WP_Query(array(
    'post_type'      => 'esp_service',
    'posts_per_page' => 3,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
));

// Default services if no posts
$default_services = array(
    array(
        'title'       => 'Dịch vụ kho vận',
        'description' => 'Lưu trữ, bảo quản và xử lý hàng hoá',
        'icon'        => 'warehouse',
        'image'       => ESP_THEME_URI . '/assets/images/service-warehouse.jpg',
    ),
    array(
        'title'       => 'Dịch vụ vận tải',
        'description' => 'Vận chuyển hàng không nội địa và quốc tế, linh hoạt theo yêu cầu của khách hàng',
        'icon'        => 'truck',
        'image'       => ESP_THEME_URI . '/assets/images/service-transport.jpg',
    ),
    array(
        'title'       => 'Dịch vụ hải quan',
        'description' => 'Thủ tục thông quan, khai báo hải quan, giải quyết giấy tờ xuất nhập khẩu',
        'icon'        => 'file-alt',
        'image'       => ESP_THEME_URI . '/assets/images/service-customs.jpg',
    ),
);
?>

<section id="services" class="services-section">
    <div class="container">
        <h2 class="section-title text-center">Dịch vụ nổi bật</h2>
        
        <div class="services-grid">
            <?php if ($services->have_posts()) : ?>
                <?php while ($services->have_posts()) : $services->the_post(); ?>
                    <div class="service-card">
                        <div class="service-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('esp-service'); ?>
                            <?php endif; ?>
                            <div class="service-overlay">
                                <h3 class="service-title"><?php the_title(); ?></h3>
                                <p class="service-description"><?php echo get_the_excerpt(); ?></p>
                                <a href="<?php the_permalink(); ?>" class="service-link">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <?php foreach ($default_services as $service) : ?>
                    <div class="service-card">
                        <div class="service-image">
                            <img src="<?php echo esc_url($service['image']); ?>" alt="<?php echo esc_attr($service['title']); ?>">
                            <div class="service-overlay">
                                <h3 class="service-title"><?php echo esc_html($service['title']); ?></h3>
                                <p class="service-description"><?php echo esc_html($service['description']); ?></p>
                                <a href="#" class="service-link">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
