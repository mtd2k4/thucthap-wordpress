<?php
if (!defined('ABSPATH')) {
    exit;
}

define('DUNG_SHOP_VERSION', '1.1.0');

require_once get_template_directory() . '/inc/template-functions.php';

function dung_shop_setup(): void
{
    load_theme_textdomain('dung-shop', get_template_directory() . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 260,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    add_theme_support('custom-background', [
        'default-color' => 'ffffff',
    ]);

    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    register_nav_menus([
        'menu-chinh'      => __('Menu chính', 'dung-shop'),
        'menu-chan-trang' => __('Menu chân trang', 'dung-shop'),
    ]);

    add_image_size('dung-shop-thumb', 800, 800, true);
    add_image_size('dung-shop-banner', 1400, 900, true);

    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'dung_shop_setup');

function dung_shop_content_width(): void
{
    $GLOBALS['content_width'] = apply_filters('dung_shop_content_width', 1200);
}
add_action('after_setup_theme', 'dung_shop_content_width', 0);

function dung_shop_widgets_init(): void
{
    register_sidebar([
        'name'          => __('Sidebar bài viết', 'dung-shop'),
        'id'            => 'sidebar-blog',
        'description'   => __('Hiển thị ở trang bài viết, lưu trữ và tìm kiếm.', 'dung-shop'),
        'before_widget' => '<section id="%1$s" class="widget card %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Sidebar cửa hàng', 'dung-shop'),
        'id'            => 'sidebar-shop',
        'description'   => __('Hiển thị ở trang shop WooCommerce.', 'dung-shop'),
        'before_widget' => '<section id="%1$s" class="widget card %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Chân trang cột 1', 'dung-shop'),
        'id'            => 'footer-1',
        'before_widget' => '<section id="%1$s" class="widget footer-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="footer-title">',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Chân trang cột 2', 'dung-shop'),
        'id'            => 'footer-2',
        'before_widget' => '<section id="%1$s" class="widget footer-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="footer-title">',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Chân trang cột 3', 'dung-shop'),
        'id'            => 'footer-3',
        'before_widget' => '<section id="%1$s" class="widget footer-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="footer-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'dung_shop_widgets_init');

function dung_shop_scripts(): void
{
    wp_enqueue_style(
        'dung-shop-style',
        get_stylesheet_uri(),
        [],
        DUNG_SHOP_VERSION
    );

    wp_enqueue_style(
        'dung-shop-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['dung-shop-style'],
        DUNG_SHOP_VERSION
    );

    wp_enqueue_script(
        'dung-shop-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        DUNG_SHOP_VERSION,
        true
    );

    wp_localize_script('dung-shop-main', 'DungShopData', [
        'menuLabel' => __('Chuyển đổi menu', 'dung-shop'),
    ]);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'dung_shop_scripts');

function dung_shop_body_classes(array $classes): array
{
    if (!is_active_sidebar('sidebar-blog') && !is_shop() && !is_product_taxonomy()) {
        $classes[] = 'no-blog-sidebar';
    }

    if (class_exists('WooCommerce')) {
        $classes[] = 'woocommerce-ready';
    }

    return $classes;
}
add_filter('body_class', 'dung_shop_body_classes');

function dung_shop_pingback_header(): void
{
    if (is_singular() && pings_open()) {
        echo '<link rel="pingback" href="' . esc_url(get_bloginfo('pingback_url')) . '">';
    }
}
add_action('wp_head', 'dung_shop_pingback_header');

function dung_shop_cart_count_fragment(array $fragments): array
{
    if (!class_exists('WooCommerce') || !WC()->cart) {
        return $fragments;
    }

    ob_start();
    ?>
    <span class="cart-count"><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();

    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'dung_shop_cart_count_fragment');

function dung_shop_cart_link(): string
{
    if (!class_exists('WooCommerce')) {
        return '';
    }

    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    $url   = wc_get_cart_url();

    return sprintf(
        '<a class="header-cart-link" href="%1$s"><span class="action-icon" aria-hidden="true">🛒</span><span class="action-label">%2$s</span><span class="cart-count">%3$s</span></a>',
        esc_url($url),
        esc_html__('Giỏ hàng', 'dung-shop'),
        esc_html($count)
    );
}

function dung_shop_account_link(): string
{
    if (!class_exists('WooCommerce')) {
        return sprintf(
            '<a class="header-action-link" href="%1$s"><span class="action-icon" aria-hidden="true">👤</span><span class="action-label">%2$s</span></a>',
            esc_url(wp_login_url()),
            esc_html__('Tài khoản', 'dung-shop')
        );
    }

    return sprintf(
        '<a class="header-action-link" href="%1$s"><span class="action-icon" aria-hidden="true">👤</span><span class="action-label">%2$s</span></a>',
        esc_url(wc_get_page_permalink('myaccount')),
        esc_html__('Tài khoản', 'dung-shop')
    );
}

function dung_shop_maybe_remove_wc_sidebar(): void
{
    if ((function_exists('is_cart') && is_cart()) || (function_exists('is_checkout') && is_checkout()) || (function_exists('is_account_page') && is_account_page())) {
        remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    }
}
add_action('template_redirect', 'dung_shop_maybe_remove_wc_sidebar');

function dung_shop_related_products_args(array $args): array
{
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;

    return $args;
}
add_filter('woocommerce_output_related_products_args', 'dung_shop_related_products_args');

function dung_shop_products_per_page(int $per_page): int
{
    return 12;
}
add_filter('loop_shop_per_page', 'dung_shop_products_per_page', 20);

add_filter('woocommerce_show_page_title', '__return_false');
add_filter('woocommerce_enqueue_styles', '__return_empty_array');
