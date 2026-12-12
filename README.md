# Bếp Nhà

Website chia sẻ công thức bằng PHP thuần và SQLite. Có đăng ký, đăng nhập, đăng xuất, tìm theo tên hoặc nguyên liệu không cần gõ dấu, lọc danh mục, lưu yêu thích, đăng ảnh và quản lý món của bạn.

## Chạy trên máy cá nhân

Dùng PHP 8.1 trở lên với các phần mở rộng PDO, pdo_sqlite và mbstring. Kiểm tra bằng `php -m`. Trên Ubuntu hoặc Debian có thể cài bằng `sudo apt install php-cli php-sqlite3 php-mbstring`. Nếu dùng XAMPP, bật extension pdo_sqlite và mbstring trong php.ini, thêm thư mục php vào PATH.

Trong thư mục chứa README.md, chạy:

```sh
php -S localhost:8000 -t public
```

Mở http://localhost:8000, chọn **Đăng nhập → Đăng ký**. Không cần Composer hay nhập SQL. SQLite và 8 món mẫu được tạo tự động lần đầu. PHP cần quyền ghi vào thư mục data hoặc quyền tạo thư mục này. Ảnh tải lên tối đa 2 MB, định dạng JPG, PNG hoặc WebP.

Chỉ phục vụ thư mục public. Đặt dự án ngoài htdocs nếu dùng máy chủ tích hợp PHP. Thư mục data chứa thông tin riêng tư, phiên đăng nhập và cơ sở dữ liệu bep.sqlite gồm cả ảnh. Dữ liệu này không đồng bộ qua Git. Sao lưu bep.sqlite khi máy chủ đã dừng. Máy chủ tích hợp PHP dùng để phát triển cục bộ.

## Nguồn

Ảnh và công thức tham khảo từ [HowToCook](https://github.com/Anduin2017/HowToCook) theo [The Unlicense](https://github.com/Anduin2017/HowToCook/blob/master/LICENSE). Các món được viết lại bằng tiếng Việt, có điều chỉnh định lượng và cách nấu. Từng trang chi tiết có liên kết tới thư mục gốc. Ảnh được nén và lưu tại public/img.

## Tài liệu báo cáo

Xem [BAO_CAO.md](BAO_CAO.md) để theo dõi luồng xử lý và các bảng dữ liệu.

Nếu cần nhập thủ công, dùng bản giải nén mới và SQLite 3 trước khi chạy PHP. Chỉ nhập vào cơ sở dữ liệu trống.

```sh
mkdir data
sqlite3 data/bep.sqlite ".read bep.sql"
```
