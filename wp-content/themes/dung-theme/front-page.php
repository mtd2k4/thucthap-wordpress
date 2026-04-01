<?php get_header(); ?>

<main id="primary" class="site-main">
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"><?php esc_html_e('Giao diện bán hàng tối ưu', 'dung-shop'); ?></span>
                <h1><?php bloginfo('name'); ?></h1>
                <p class="hero-description"><?php bloginfo('description'); ?></p>

                <div class="hero-actions">
                    <?php if (class_exists('WooCommerce')) : ?>
                        <a class="button button-primary" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
                            <?php esc_html_e('Mua sắm ngay', 'dung-shop'); ?>
                        </a>
                        <a class="button button-secondary" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">
                            <?php esc_html_e('Xem tài khoản', 'dung-shop'); ?>
                        </a>
                    <?php else : ?>
                        <a class="button button-primary" href="<?php echo esc_url(admin_url('plugin-install.php?s=woocommerce&tab=search&type=term')); ?>">
                            <?php esc_html_e('Cài WooCommerce', 'dung-shop'); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="hero-trust-list">
                    <span><?php esc_html_e('Hỗ trợ tư vấn nhanh', 'dung-shop'); ?></span>
                    <span><?php esc_html_e('Giao hàng toàn quốc', 'dung-shop'); ?></span>
                    <span><?php esc_html_e('Đổi trả thuận tiện', 'dung-shop'); ?></span>
                </div>
            </div>

            <div class="hero-showcase card">
                <span class="hero-showcase-badge"><?php esc_html_e('Best Seller', 'dung-shop'); ?></span>
                <h2><?php esc_html_e('Thiết kế tối ưu chuyển đổi cho website bán hàng', 'dung-shop'); ?></h2>
                <p><?php esc_html_e('Bố cục được dựng theo chuẩn storefront hiện đại: ưu tiên tìm kiếm, nhấn mạnh lợi ích mua hàng, trưng bày sản phẩm nổi bật và hỗ trợ checkout rõ ràng.', 'dung-shop'); ?></p>

                <div class="hero-metrics">
                    <div>
                        <strong>24/7</strong>
                        <span><?php esc_html_e('Hỗ trợ khách hàng', 'dung-shop'); ?></span>
                    </div>
                    <div>
                        <strong>7 ngày</strong>
                        <span><?php esc_html_e('Đổi trả linh hoạt', 'dung-shop'); ?></span>
                    </div>
                    <div>
                        <strong>100%</strong>
                        <span><?php esc_html_e('Responsive mobile', 'dung-shop'); ?></span>
                    </div>
                </div>

                <div class="hero-note">
                    <span><?php esc_html_e('Tập trung vào bán hàng', 'dung-shop'); ?></span>
                    <span><?php esc_html_e('Dễ tuỳ biến bằng PHP + CSS', 'dung-shop'); ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="service-section">
        <div class="container service-grid">
            <article class="service-card card">
                <div class="service-icon">🚚</div>
                <h3><?php esc_html_e('Giao hàng nhanh', 'dung-shop'); ?></h3>
                <p><?php esc_html_e('Xử lý đơn linh hoạt, giao nội thành và toàn quốc với quy trình rõ ràng.', 'dung-shop'); ?></p>
            </article>
            <article class="service-card card">
                <div class="service-icon">💳</div>
                <h3><?php esc_html_e('Thanh toán đa dạng', 'dung-shop'); ?></h3>
                <p><?php esc_html_e('Hỗ trợ COD, chuyển khoản ngân hàng và mở rộng cổng thanh toán dễ dàng.', 'dung-shop'); ?></p>
            </article>
            <article class="service-card card">
                <div class="service-icon">🛡️</div>
                <h3><?php esc_html_e('An tâm mua sắm', 'dung-shop'); ?></h3>
                <p><?php esc_html_e('Nêu rõ chính sách đổi trả, hậu mãi và hỗ trợ sau bán cho khách hàng.', 'dung-shop'); ?></p>
            </article>
            <article class="service-card card">
                <div class="service-icon">🎁</div>
                <h3><?php esc_html_e('Khuyến mãi nổi bật', 'dung-shop'); ?></h3>
                <p><?php esc_html_e('Dễ gắn flash sale, sản phẩm nổi bật, combo và mã giảm giá ở trang chủ.', 'dung-shop'); ?></p>
            </article>
        </div>
    </section>

    <?php if (class_exists('WooCommerce')) : ?>
        <?php
        $dung_shop_terms = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'parent'     => 0,
            'number'     => 6,
            'orderby'    => 'count',
            'order'      => 'DESC',
        ]);
        ?>

        <?php if (!is_wp_error($dung_shop_terms) && !empty($dung_shop_terms)) : ?>
            <section class="section-block">
                <div class="container">
                    <div class="section-heading">
                        <div>
                            <span class="section-kicker"><?php esc_html_e('Danh mục', 'dung-shop'); ?></span>
                            <h2><?php esc_html_e('Ngành hàng nổi bật', 'dung-shop'); ?></h2>
                        </div>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Khám phá cửa hàng', 'dung-shop'); ?></a>
                    </div>

                    <div class="category-grid">
                        <?php foreach ($dung_shop_terms as $term) : ?>
                            <?php
                            $thumbnail_id = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
                            $image_url    = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'medium') : '';
                            ?>
                            <a class="category-card card" href="<?php echo esc_url(get_term_link($term)); ?>">
                                <div class="category-card-media">
                                    <?php if ($image_url) : ?>
                                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>">
                                    <?php else : ?>
                                        <span class="category-card-placeholder"><?php echo esc_html(function_exists('mb_substr') ? mb_substr($term->name, 0, 1) : substr($term->name, 0, 1)); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="category-card-body">
                                    <h3><?php echo esc_html($term->name); ?></h3>
                                    <p><?php echo esc_html(sprintf(_n('%d sản phẩm', '%d sản phẩm', (int) $term->count, 'dung-shop'), (int) $term->count)); ?></p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <section class="section-block section-alt">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><?php esc_html_e('Khuyến mãi', 'dung-shop'); ?></span>
                        <h2><?php esc_html_e('Deal đang được quan tâm', 'dung-shop'); ?></h2>
                    </div>
                </div>
                <div class="products-block">
                    <?php echo do_shortcode('[products on_sale="true" limit="4" columns="4" orderby="date" order="DESC"]'); ?>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="container promo-banner card">
                <div>
                    <span class="section-kicker"><?php esc_html_e('Ưu đãi hôm nay', 'dung-shop'); ?></span>
                    <h2><?php esc_html_e('Tạo điểm nhấn cho chương trình freeship, flash sale hoặc combo bán chạy', 'dung-shop'); ?></h2>
                    <p><?php esc_html_e('Bạn chỉ cần sửa nội dung khối này trong front-page.php hoặc nối với banner từ Elementor / widget HTML là xong.', 'dung-shop'); ?></p>
                </div>
                <div class="promo-banner-actions">
                    <a class="button button-primary" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Xem toàn bộ sản phẩm', 'dung-shop'); ?></a>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><?php esc_html_e('Nổi bật', 'dung-shop'); ?></span>
                        <h2><?php esc_html_e('Sản phẩm bán chạy', 'dung-shop'); ?></h2>
                    </div>
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Xem shop', 'dung-shop'); ?></a>
                </div>

                <div class="products-block">
                    <?php echo do_shortcode('[featured_products limit="8" columns="4"]'); ?>
                </div>
            </div>
        </section>

        <section class="section-block section-light">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker"><?php esc_html_e('Mới về', 'dung-shop'); ?></span>
                        <h2><?php esc_html_e('Sản phẩm mới cập nhật', 'dung-shop'); ?></h2>
                    </div>
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Mua sắm ngay', 'dung-shop'); ?></a>
                </div>

                <div class="products-block">
                    <?php echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC" visibility="visible"]'); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section-block">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-kicker"><?php esc_html_e('Tin tức', 'dung-shop'); ?></span>
                    <h2><?php esc_html_e('Bài viết mới từ cửa hàng', 'dung-shop'); ?></h2>
                </div>
            </div>

            <div class="post-grid post-grid-3">
                <?php
                $dung_shop_recent_posts = new WP_Query([
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                ]);

                if ($dung_shop_recent_posts->have_posts()) :
                    while ($dung_shop_recent_posts->have_posts()) :
                        $dung_shop_recent_posts->the_post();
                        get_template_part('template-parts/content', 'post');
                    endwhile;
                    wp_reset_postdata();
                else :
                    get_template_part('template-parts/content', 'none');
                endif;
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
