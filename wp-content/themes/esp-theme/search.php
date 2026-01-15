<?php
/**
 * Search Results Template
 * 
 * @package ESP_Theme
 */

get_header();
?>

<div class="search-results-page">
    <div class="container">
        
        <header class="search-header">
            <h1 class="search-title">
                Kết quả tìm kiếm cho: <span>"<?php echo get_search_query(); ?>"</span>
            </h1>
        </header>

        <?php if (have_posts()) : ?>
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('esp-blog'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <div class="post-meta">
                                <span class="post-type"><?php echo get_post_type_object(get_post_type())->labels->singular_name; ?></span>
                                <span class="post-date"><?php echo get_the_date(); ?></span>
                            </div>
                            
                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Xem chi tiết <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => '<i class="fas fa-chevron-left"></i>',
                    'next_text' => '<i class="fas fa-chevron-right"></i>',
                ));
                ?>
            </div>
        <?php else : ?>
            <div class="no-results">
                <h2>Không tìm thấy kết quả</h2>
                <p>Xin lỗi, không tìm thấy nội dung phù hợp với từ khóa của bạn. Vui lòng thử lại với từ khóa khác.</p>
                
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" class="search-field" placeholder="Tìm kiếm..." name="s">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
