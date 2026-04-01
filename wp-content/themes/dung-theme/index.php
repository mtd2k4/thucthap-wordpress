<?php get_header(); ?>

<?php dung_shop_page_header(__('Tin tức', 'dung-shop'), __('Bài viết mới nhất từ website.', 'dung-shop')); ?>

<main id="primary" class="site-main">
    <div class="container content-with-sidebar">
        <div class="content-area">
            <?php if (have_posts()) : ?>
                <div class="post-grid">
                    <?php
                    while (have_posts()) :
                        the_post();
                        get_template_part('template-parts/content', get_post_type());
                    endwhile;
                    ?>
                </div>

                <?php the_posts_pagination(); ?>
            <?php else : ?>
                <?php get_template_part('template-parts/content', 'none'); ?>
            <?php endif; ?>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php get_footer(); ?>
