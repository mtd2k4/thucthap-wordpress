        <footer class="site-footer">
            <div class="container footer-grid">
                <div class="footer-brand-col">
                    <h3 class="footer-title"><?php bloginfo('name'); ?></h3>
                    <p class="footer-desc"><?php bloginfo('description'); ?></p>
                    <ul class="footer-contact-list">
                        <li><?php esc_html_e('Hotline: 0123 456 789', 'dung-shop'); ?></li>
                        <li><?php esc_html_e('Email: hello@example.com', 'dung-shop'); ?></li>
                        <li><?php esc_html_e('Thời gian hỗ trợ: 08:00 - 22:00 mỗi ngày', 'dung-shop'); ?></li>
                    </ul>
                </div>

                <div>
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <?php dynamic_sidebar('footer-1'); ?>
                    <?php else : ?>
                        <h3 class="footer-title"><?php esc_html_e('Chính sách mua hàng', 'dung-shop'); ?></h3>
                        <ul class="footer-link-list">
                            <li><a href="#"><?php esc_html_e('Hướng dẫn đặt hàng', 'dung-shop'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Phương thức thanh toán', 'dung-shop'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Chính sách vận chuyển', 'dung-shop'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Đổi trả & hoàn tiền', 'dung-shop'); ?></a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <div>
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <?php dynamic_sidebar('footer-2'); ?>
                    <?php else : ?>
                        <h3 class="footer-title"><?php esc_html_e('Hỗ trợ khách hàng', 'dung-shop'); ?></h3>
                        <ul class="footer-link-list">
                            <li><a href="#"><?php esc_html_e('Theo dõi đơn hàng', 'dung-shop'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Câu hỏi thường gặp', 'dung-shop'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Bảo hành sản phẩm', 'dung-shop'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Liên hệ tư vấn', 'dung-shop'); ?></a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <div>
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <?php dynamic_sidebar('footer-3'); ?>
                    <?php else : ?>
                        <h3 class="footer-title"><?php esc_html_e('Cam kết dịch vụ', 'dung-shop'); ?></h3>
                        <ul class="footer-link-list">
                            <li><?php esc_html_e('Giao hàng toàn quốc', 'dung-shop'); ?></li>
                            <li><?php esc_html_e('Thanh toán linh hoạt', 'dung-shop'); ?></li>
                            <li><?php esc_html_e('Hỗ trợ kỹ thuật sau bán', 'dung-shop'); ?></li>
                            <li><?php esc_html_e('Tư vấn chọn sản phẩm phù hợp', 'dung-shop'); ?></li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <div class="container footer-bottom">
                <div class="footer-payments">
                    <span><?php esc_html_e('Thanh toán:', 'dung-shop'); ?></span>
                    <span class="payment-pill">COD</span>
                    <span class="payment-pill">Bank Transfer</span>
                    <span class="payment-pill">VNPay / MoMo</span>
                </div>

                <div class="footer-bottom-links">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'menu-chan-trang',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ]);
                    ?>
                </div>

                <p class="footer-copyright">&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('Giao diện bán hàng tối ưu cho WooCommerce.', 'dung-shop'); ?></p>
            </div>
        </footer>
    </div>

<?php wp_footer(); ?>
</body>
</html>
