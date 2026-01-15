<?php
/**
 * Sidebar Template
 * 
 * @package ESP_Theme
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="sidebar" class="sidebar widget-area">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
