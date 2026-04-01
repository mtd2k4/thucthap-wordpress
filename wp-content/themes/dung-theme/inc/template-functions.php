<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('dung_shop_posted_on')) {
    function dung_shop_posted_on(): void
    {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

        if (get_the_time('U') !== get_the_modified_time('U')) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time>';
        }

        $time_string = sprintf(
            $time_string,
            esc_attr(get_the_date(DATE_W3C)),
            esc_html(get_the_date()),
            esc_attr(get_the_modified_date(DATE_W3C)),
            esc_html(get_the_modified_date())
        );

        echo '<span class="posted-on">' . wp_kses_post($time_string) . '</span>';
    }
}

if (!function_exists('dung_shop_posted_by')) {
    function dung_shop_posted_by(): void
    {
        echo '<span class="byline">' . esc_html__('Bởi', 'dung-shop') . ' ' . esc_html(get_the_author()) . '</span>';
    }
}

if (!function_exists('dung_shop_page_header')) {
    function dung_shop_page_header(string $title = '', string $desc = ''): void
    {
        $title = $title ?: wp_get_document_title();
        ?>
        <section class="page-hero">
            <div class="container">
                <h1 class="page-title"><?php echo esc_html($title); ?></h1>
                <?php if ($desc) : ?>
                    <p class="page-description"><?php echo esc_html($desc); ?></p>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}

if (!function_exists('dung_shop_render_header_search')) {
    function dung_shop_render_header_search(): string
    {
        ob_start();

        if (class_exists('WooCommerce')) {
            get_product_search_form();
        } else {
            ?>
            <form role="search" method="get" class="header-search-form" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="header-search-field"><?php echo esc_html_x('Tìm kiếm:', 'label', 'dung-shop'); ?></label>
                <input id="header-search-field" type="search" class="search-field" placeholder="<?php echo esc_attr_x('Tìm kiếm sản phẩm, bài viết...', 'placeholder', 'dung-shop'); ?>" value="<?php echo esc_attr(get_search_query()); ?>" name="s">
                <button type="submit"><?php echo esc_html_x('Tìm', 'submit button', 'dung-shop'); ?></button>
            </form>
            <?php
        }

        return (string) ob_get_clean();
    }
}
