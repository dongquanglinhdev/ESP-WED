<?php
/**
 * Latest Posts Section
 * 
 * @package ESP_Theme
 */

$latest_posts = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'orderby'        => 'date',
    'order'          => 'DESC',
));
?>

<section id="latest-posts" class="posts-section">
    <div class="container">
        <h2 class="section-title text-center">Bài viết mới nhất</h2>
        
        <div class="posts-grid">
            <?php if ($latest_posts->have_posts()) : ?>
                <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
                    <article class="post-card">
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('esp-blog'); ?>
                                <?php else : ?>
                                    <img src="<?php echo ESP_THEME_URI; ?>/assets/images/post-placeholder.jpg" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </a>
                        </div>
                        
                        <div class="post-content">
                            <h3 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <div class="post-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                            </div>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <!-- Default posts if none exist -->
                <article class="post-card">
                    <div class="post-thumbnail">
                        <img src="<?php echo ESP_THEME_URI; ?>/assets/images/post-placeholder.jpg" alt="Post">
                    </div>
                    <div class="post-content">
                        <h3 class="post-title"><a href="#">Vingroup chi 28 triệu USD lập công ty tại Congo, làm dự án 6.300ha</a></h3>
                        <div class="post-excerpt">Vingroup lên kế hoạch thành lập công ty con với vốn 28 triệu USD tại Congo...</div>
                    </div>
                </article>
                
                <article class="post-card">
                    <div class="post-thumbnail">
                        <img src="<?php echo ESP_THEME_URI; ?>/assets/images/post-placeholder.jpg" alt="Post">
                    </div>
                    <div class="post-content">
                        <h3 class="post-title"><a href="#">Chủ doanh nghiệp xin làm đường sắt cao tốc bị tố di vay 30 triệu xong trốn</a></h3>
                        <div class="post-excerpt">Tập đoàn Discovery bị tố nợ tiền một tờ báo chính thống lên Chủ tịch HĐQT...</div>
                    </div>
                </article>
                
                <article class="post-card">
                    <div class="post-thumbnail">
                        <img src="<?php echo ESP_THEME_URI; ?>/assets/images/post-placeholder.jpg" alt="Post">
                    </div>
                    <div class="post-content">
                        <h3 class="post-title"><a href="#">Sự thật giật mình: Kho vàng của Trái Đất sẽ cạn kiệt sau 2 thập kỷ nữa</a></h3>
                        <div class="post-excerpt">Toàn bộ vàng nhân loại còn sở hữu chỉ giữ gọn trong một khối lập phương cạnh 23m...</div>
                    </div>
                </article>
            <?php endif; ?>
        </div>

        <div class="posts-more text-center">
            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="btn btn-outline">
                Xem thêm bài viết
            </a>
        </div>
    </div>
</section>
