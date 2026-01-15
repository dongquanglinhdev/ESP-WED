<?php
/**
 * Advantages Section
 * 
 * @package ESP_Theme
 */

$advantages = array(
    array(
        'icon'  => 'warehouse',
        'title' => 'Sở hữu và liên kết hệ thống kho bãi tại nhiều khu vực cửa khẩu',
    ),
    array(
        'icon'  => 'clock',
        'title' => 'Tối ưu thời gian xử lý',
    ),
    array(
        'icon'  => 'tachometer-alt',
        'title' => 'Tăng tốc độ thông quan',
    ),
    array(
        'icon'  => 'microchip',
        'title' => 'Nền tảng công nghệ hiện đại',
    ),
    array(
        'icon'  => 'cogs',
        'title' => 'Quy trình vận hành chuẩn hóa',
    ),
);
?>

<section id="advantages" class="advantages-section">
    <div class="container">
        <h2 class="section-title text-center">Lợi thế cạnh tranh</h2>
        
        <div class="advantages-grid">
            <?php foreach ($advantages as $advantage) : ?>
                <div class="advantage-item">
                    <div class="advantage-icon">
                        <i class="fas fa-<?php echo esc_attr($advantage['icon']); ?>"></i>
                    </div>
                    <h4 class="advantage-title"><?php echo esc_html($advantage['title']); ?></h4>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
