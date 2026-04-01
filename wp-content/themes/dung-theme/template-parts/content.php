<article id="post-<?php the_ID(); ?>" <?php post_class('card post-card'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <a class="post-thumbnail" href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail('large'); ?>
        </a>
    <?php endif; ?>

    <div class="post-card-body">
        <div class="entry-meta">
            <?php dung_shop_posted_on(); ?>
            <?php dung_shop_posted_by(); ?>
        </div>

        <h2 class="entry-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>

        <div class="entry-summary">
            <?php the_excerpt(); ?>
        </div>

        <a class="text-link" href="<?php the_permalink(); ?>">
            <?php esc_html_e('Đọc tiếp', 'dung-shop'); ?>
        </a>
    </div>
</article>
