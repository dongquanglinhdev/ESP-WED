<?php
/**
 * Front Page Template - Landing Page
 * 
 * @package ESP_Theme
 */

get_header();
?>

<!-- Hero Slider Section -->
<?php get_template_part('template-parts/section', 'hero'); ?>

<!-- Introduction Section -->
<?php get_template_part('template-parts/section', 'intro'); ?>

<!-- Services Section -->
<?php get_template_part('template-parts/section', 'services'); ?>

<!-- Advantages Section -->
<?php get_template_part('template-parts/section', 'advantages'); ?>

<!-- Partners Section -->
<?php get_template_part('template-parts/section', 'partners'); ?>

<!-- Latest Posts Section -->
<?php get_template_part('template-parts/section', 'posts'); ?>

<!-- CTA Section -->
<?php get_template_part('template-parts/section', 'cta'); ?>

<?php
get_footer();
