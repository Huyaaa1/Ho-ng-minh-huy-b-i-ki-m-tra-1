HƯỚNG DẪN CHẠY BÀI QUẢN LÝ SẢN PHẨM

1. Giải nén thư mục shop_php_mvc vào:
   C:\xampp\htdocs\

2. Mở XAMPP, bật Apache và MySQL.

3. Mở trình duyệt:
   http://localhost/phpmyadmin

4. Chọn tab Import (Nhập), chọn file:
   shop_php_mvc/database/shop_db.sql
   rồi nhấn Import/Go.
   Hoặc mở tab SQL, dán toàn bộ nội dung file shop_db.sql và chạy.

5. Mở website:
   http://localhost/shop_php_mvc/

6. Nếu MySQL của bạn có mật khẩu, sửa username/password trong:
   config/database.php

CÁC CHỨC NĂNG ĐÃ LÀM
- PDO kết nối MySQL.
- MVC: Model, View, Controller.
- Dropdown lấy danh mục từ bảng categories.
- Thêm sản phẩm vào bảng products.
- Hiển thị sản phẩm kèm tên danh mục bằng INNER JOIN.
- Lọc sản phẩm theo danh mục.
- Xóa sản phẩm có hộp thoại xác nhận.
- Giao diện Bootstrap và CSS cơ bản.

CẤU TRÚC
config/database.php
models/Product.php
controllers/ProductController.php
views/products/index.php
assets/style.css
database/shop_db.sql
index.php

LƯU Ý
- Bài dùng PHP thuần, không dùng Laravel.
- Bootstrap được tải từ CDN nên cần Internet để hiển thị đầy đủ giao diện Bootstrap.
