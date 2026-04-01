<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header class="site-header">
        <div class="topbar">
            <div class="container topbar-inner">
                <div class="topbar-left">
                    <span class="topbar-badge"><?php esc_html_e('Freeship', 'dung-shop'); ?></span>
                    <p class="topbar-text"><?php esc_html_e('Đổi trả trong 7 ngày - Kiểm tra hàng trước khi thanh toán', 'dung-shop'); ?></p>
                </div>

                <div class="topbar-actions">
                    <?php if (class_exists('WooCommerce')) : ?>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Cửa hàng', 'dung-shop'); ?></a>
                        <a href="<?php echo esc_url(wc_get_page_permalink('checkout')); ?>"><?php esc_html_e('Thanh toán', 'dung-shop'); ?></a>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Trang chủ', 'dung-shop'); ?></a>
                    <?php endif; ?>
                    <span class="topbar-divider" aria-hidden="true"></span>
                    <a href="tel:0123456789"><?php esc_html_e('Hotline: 0123 456 789', 'dung-shop'); ?></a>
                </div>
            </div>
        </div>

        <div class="container header-main">
            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <div class="site-logo"><?php the_custom_logo(); ?></div>
                <?php endif; ?>

                <div class="site-identity">
                    <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>">
                        <?php bloginfo('name'); ?>
                    </a>
                    <p class="site-tagline"><?php bloginfo('description'); ?></p>
                </div>
            </div>

            <div class="header-search" aria-label="<?php esc_attr_e('Tìm kiếm', 'dung-shop'); ?>">
                <?php echo dung_shop_render_header_search(); ?>
            </div>

            <div class="header-actions">
                <?php echo dung_shop_account_link(); ?>
                <?php if (class_exists('WooCommerce')) : ?>
                    <a class="header-action-link hide-mobile" href="<?php echo esc_url(wc_get_page_permalink('checkout')); ?>">
                        <span class="action-icon" aria-hidden="true">💳</span>
                        <span class="action-label"><?php esc_html_e('Thanh toán', 'dung-shop'); ?></span>
                    </a>
                    <?php echo dung_shop_cart_link(); ?>
                <?php endif; ?>
            </div>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e('Mở menu', 'dung-shop'); ?>">
                <span class="menu-toggle-bar"></span>
                <span class="menu-toggle-bar"></span>
                <span class="menu-toggle-bar"></span>
            </button>
        </div>

        <div class="header-nav-wrap">
            <div class="container header-nav-inner">
                <nav class="primary-navigation" aria-label="<?php esc_attr_e('Menu chính', 'dung-shop'); ?>">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'menu-chinh',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ]);
                    ?>
                </nav>

                <div class="header-nav-meta">
                    <span><?php esc_html_e('Thanh toán COD & chuyển khoản', 'dung-shop'); ?></span>
                    <span><?php esc_html_e('Hỗ trợ tư vấn 24/7', 'dung-shop'); ?></span>
                </div>
            </div>
        </div>
    </header>
