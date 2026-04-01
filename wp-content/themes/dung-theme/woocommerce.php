<?php get_header(); ?>

<?php
if (is_shop()) {
    dung_shop_page_header(woocommerce_page_title(false), __('Khám phá các sản phẩm mới nhất của chúng tôi.', 'dung-shop'));
} elseif (is_product_taxonomy()) {
    dung_shop_page_header(single_term_title('', false), wp_strip_all_tags(term_description()));
} elseif (function_exists('is_product') && is_product()) {
    dung_shop_page_header(get_the_title(), __('Thông tin chi tiết, hình ảnh và mô tả sản phẩm.', 'dung-shop'));
} elseif (function_exists('is_cart') && is_cart()) {
    dung_shop_page_header(__('Giỏ hàng', 'dung-shop'), __('Kiểm tra lại sản phẩm, số lượng và mã giảm giá trước khi thanh toán.', 'dung-shop'));
} elseif (function_exists('is_checkout') && is_checkout()) {
    dung_shop_page_header(__('Thanh toán', 'dung-shop'), __('Điền thông tin nhận hàng và lựa chọn phương thức thanh toán phù hợp.', 'dung-shop'));
} elseif (function_exists('is_account_page') && is_account_page()) {
    dung_shop_page_header(__('Tài khoản của tôi', 'dung-shop'), __('Quản lý đơn hàng, địa chỉ giao hàng và thông tin tài khoản.', 'dung-shop'));
}
?>

<main id="primary" class="site-main">
    <div class="container shop-layout<?php echo ((function_exists('is_cart') && is_cart()) || (function_exists('is_checkout') && is_checkout()) || (function_exists('is_account_page') && is_account_page())) ? ' shop-layout-full' : ''; ?>">
        <div class="shop-content">
            <?php woocommerce_content(); ?>
        </div>

        <?php if (!(function_exists('is_cart') && is_cart()) && !(function_exists('is_checkout') && is_checkout()) && !(function_exists('is_account_page') && is_account_page())) : ?>
            <aside class="shop-sidebar">
                <?php
                if (is_active_sidebar('sidebar-shop')) {
                    dynamic_sidebar('sidebar-shop');
                } else {
                    do_action('woocommerce_sidebar');
                }
                ?>
            </aside>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
