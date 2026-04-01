<?php get_header(); ?>

<?php
while (have_posts()) :
    the_post();
    dung_shop_page_header(get_the_title());
    ?>
    <main id="primary" class="site-main">
        <div class="container content-with-sidebar">
            <div class="content-area">
                <?php get_template_part('template-parts/content', 'single'); ?>

                <?php
                if (comments_open() || get_comments_number()) {
                    comments_template();
                }
                ?>
            </div>

            <?php get_sidebar(); ?>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
