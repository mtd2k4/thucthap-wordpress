<article id="post-<?php the_ID(); ?>" <?php post_class('card page-card'); ?>>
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
