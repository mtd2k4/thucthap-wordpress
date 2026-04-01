<article id="post-<?php the_ID(); ?>" <?php post_class('card single-post-card'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="single-thumbnail"><?php the_post_thumbnail('full'); ?></div>
    <?php endif; ?>

    <div class="entry-meta">
        <?php dung_shop_posted_on(); ?>
        <?php dung_shop_posted_by(); ?>
    </div>

    <div class="entry-content">
        <?php the_content(); ?>
        <?php
        wp_link_pages([
            'before' => '<div class="page-links">' . esc_html__('Trang:', 'dung-shop'),
            'after'  => '</div>',
        ]);
        ?>
    </div>
</article>
