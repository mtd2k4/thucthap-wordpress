<?php get_header(); ?>

<?php dung_shop_page_header(__('Không tìm thấy trang', 'dung-shop'), __('Liên kết bạn truy cập không tồn tại hoặc đã bị di chuyển.', 'dung-shop')); ?>

<main id="primary" class="site-main">
    <div class="container error-404-wrap">
        <div class="card error-card">
            <h2>404</h2>
            <p><?php esc_html_e('Hãy thử quay về trang chủ hoặc tìm kiếm nội dung khác.', 'dung-shop'); ?></p>
            <a class="button button-primary" href="<?php echo esc_url(home_url('/')); ?>">
                <?php esc_html_e('Về trang chủ', 'dung-shop'); ?>
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>
