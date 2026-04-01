<?php
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area card">
    <?php if (have_comments()) : ?>
        <h3 class="comments-title">
            <?php
            $dung_shop_comment_count = get_comments_number();
            printf(
                esc_html(_n('%s bình luận', '%s bình luận', $dung_shop_comment_count, 'dung-shop')),
                esc_html(number_format_i18n($dung_shop_comment_count))
            );
            ?>
        </h3>

        <ol class="comment-list">
            <?php
            wp_list_comments([
                'style'      => 'ol',
                'short_ping' => true,
            ]);
            ?>
        </ol>

        <?php the_comments_pagination(); ?>
    <?php endif; ?>

    <?php comment_form(); ?>
</div>
