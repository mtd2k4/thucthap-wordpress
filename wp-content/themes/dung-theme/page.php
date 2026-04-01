<?php get_header(); ?>

<?php
while (have_posts()) :
    the_post();
    dung_shop_page_header(get_the_title());
    ?>
    <main id="primary" class="site-main">
        <div class="container single-page-wrap">
            <?php get_template_part('template-parts/content', 'page'); ?>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
