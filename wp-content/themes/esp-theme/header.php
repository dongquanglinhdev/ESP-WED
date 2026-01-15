<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Header -->
<header id="site-header" class="site-header">
    
    <div class="header-container">
        <!-- Logo -->
        <div class="site-logo">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-text">
                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="logo-img">
                </a>
            <?php endif; ?>
        </div>

        <!-- Navigation -->
        <nav id="site-navigation" class="main-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'fallback_cb'    => 'esp_fallback_menu',
            ));
            ?>
        </nav>

        <!-- Search Icon -->
        <div class="header-actions">
            <button class="search-toggle" aria-label="Search">
                <i class="fas fa-search"></i>
            </button>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" aria-label="Menu">
            <span class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </button>
    </div>

    <!-- Search Form Overlay -->
    <div class="search-overlay">
        <div class="search-overlay-content">
            <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="search" class="search-field" placeholder="Tìm kiếm..." value="<?php echo get_search_query(); ?>" name="s">
                <button type="submit" class="search-submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <button class="search-close" aria-label="Close search">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Navigation -->
<div id="mobile-nav" class="mobile-nav">
    <div class="mobile-nav-content">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_id'        => 'mobile-menu',
            'menu_class'     => 'mobile-menu',
            'container'      => false,
        ));
        ?>
    </div>
</div>

<?php
/**
 * Fallback menu if no menu assigned
 */
function esp_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Trang chủ</a></li>';
    echo '<li><a href="#">Về chúng tôi</a></li>';
    echo '<li><a href="#">Dịch vụ</a></li>';
    echo '<li><a href="#">Khách hàng</a></li>';
    echo '<li><a href="#">Chính sách</a></li>';
    echo '<li><a href="#">Blog</a></li>';
    echo '<li><a href="#">Liên hệ</a></li>';
    echo '</ul>';
}
?>

<main id="main-content" class="site-main">
