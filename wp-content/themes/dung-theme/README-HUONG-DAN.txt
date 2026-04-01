DUNG SHOP - HƯỚNG DẪN CÀI ĐẶT

1. Chép thư mục dung-shop vào:
   wp-content/themes/

2. Vào WordPress Admin > Giao diện > Giao diện (Themes)
   => kích hoạt theme "Dung Shop"

3. Cài plugin WooCommerce nếu chưa có.

4. Tạo các trang WooCommerce:
   - Cửa hàng
   - Giỏ hàng
   - Thanh toán
   - Tài khoản của tôi
   Sau đó vào WooCommerce > Cài đặt > Nâng cao để gán đúng trang.

5. Gợi ý menu:
   - Giao diện > Menu
   - Gán vào "Menu chính" và "Menu chân trang"

6. Gợi ý widget:
   - Sidebar cửa hàng: Product Categories, Filter by price, Filter by attribute
   - Sidebar bài viết: Search, Categories, Recent Posts
   - Footer: text, menu, thông tin liên hệ

7. Trang chủ:
   - Vào Cài đặt > Đọc
   - Chọn "Một trang tĩnh"
   - Chọn trang muốn làm trang chủ
   Theme đã có file front-page.php, nên khi tạo trang chủ tĩnh sẽ hiển thị giao diện chủ đề riêng.

8. Nếu muốn chỉnh màu sắc nhanh:
   sửa file assets/css/main.css

9. Nếu muốn can thiệp sâu WooCommerce:
   chỉnh hooks trong functions.php hoặc tạo override template sau.

Các file quan trọng:
   - functions.php: cấu hình theme + WooCommerce support
   - woocommerce.php: khung hiển thị shop/cart/checkout/account
   - assets/css/main.css: giao diện chính
   - header.php / footer.php: đầu và chân trang
