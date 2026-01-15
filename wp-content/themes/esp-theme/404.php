<?php
/**
 * 404 Error Page Template
 * 
 * @package ESP_Theme
 */

get_header();
?>

<div class="error-404-page">
    <div class="container">
        <div class="error-content text-center">
            <h1 class="error-title">404</h1>
            <h2 class="error-subtitle">Trang không tìm thấy</h2>
            <p class="error-description">
                Xin lỗi, trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển.
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                <i class="fas fa-home"></i> Về trang chủ
            </a>
        </div>
    </div>
</div>

<style>
.error-404-page {
    padding: 100px 0;
    min-height: 60vh;
    display: flex;
    align-items: center;
}

.error-content {
    max-width: 600px;
    margin: 0 auto;
}

.error-title {
    font-size: 8rem;
    color: var(--esp-primary);
    margin-bottom: 20px;
    line-height: 1;
}

.error-subtitle {
    font-size: 2rem;
    margin-bottom: 20px;
}

.error-description {
    color: var(--esp-gray);
    margin-bottom: 30px;
}
</style>

<?php
get_footer();
