# Bếp Nhà – Hướng dẫn trình bày mã nguồn

Website cho phép khách tra cứu món ăn theo tên hoặc nguyên liệu. Thành viên có thể lưu món, chia sẻ công thức và quản lý bài của mình. Dự án dùng PHP thuần, PDO và SQLite.

## 1. Mở những file nào khi báo cáo?

| Khi trình bày | File cần mở | Nội dung |
|---|---|---|
| Điểm vào | public/index.php | Chọn vị trí lưu dữ liệu, nạp ứng dụng và giao diện |
| Điều hướng | app/bootstrap.php | Đọc p và id trên URL, kiểm tra quyền và chọn trang bằng match |
| Lưu dữ liệu | app/database/connection.php | Kết nối SQLite bằng PDO, chuẩn bị và thực thi câu SQL có tham số |
| Lần chạy đầu | app/database/initialize.php và seed.php | Tạo bảng và thêm 8 món mẫu khi phiên bản cơ sở dữ liệu bằng 0 |
| Phiên đăng nhập | app/session.php | Lưu ID thành viên và mã chống giả mạo yêu cầu (CSRF) trong phiên |
| Hàm dùng chung | app/helpers.php | Kiểm tra đầu vào, chuyển trang, mã hóa ký tự HTML, bỏ dấu tiếng Việt |
| Bố cục | app/views/layout.php và components.php | Thanh điều hướng, biểu tượng, thời gian, khẩu phần và nút lưu món |
| Giao diện và tương tác | public/style.css và public/carousel.js | Bố cục theo kích thước màn hình và chuyển món nổi bật |

## 2. Demo theo chức năng

Các file xử lý nằm trong `app/controllers/`. Các file giao diện nằm trong `app/views/`.

| Thao tác | Xử lý | Giao diện |
|---|---|---|
| Tìm “tom”, lọc Hải sản | catalog.php gọi fold để so sánh từ khóa với tên và nguyên liệu | catalog.php, carousel.php |
| Mở món và xem nguyên liệu | bootstrap.php lấy món theo id, trả 404 nếu không tồn tại | detail.php |
| Đăng ký, đăng nhập, đăng xuất | auth.php dùng password_hash khi đăng ký và password_verify khi đăng nhập | auth.php, layout.php |
| Nhấn tim rồi mở Yêu thích | favorites.php thêm hoặc xóa cặp thành viên và món ăn | components.php, catalog.php |
| Đăng món, sửa, xóa | editor.php kiểm tra dữ liệu, loại ảnh và dung lượng tối đa 2 MB | editor.php, detail.php |

Ví dụ khi đăng món, trình duyệt gửi biểu mẫu POST tới `?p=edit`. Bootstrap kiểm tra phiên và mã CSRF. Hàm saveRecipe kiểm tra các trường, gọi recipeImage để xử lý ảnh rồi thêm bản ghi. Máy chủ chuyển hướng tới trang chi tiết theo ID mới. Khi sửa hoặc xóa, máy chủ kiểm tra chủ sở hữu và câu SQL cũng có điều kiện owner.

## 3. Quan hệ dữ liệu

Mở `bep.sql` để xem cấu trúc và dữ liệu mẫu. Cơ sở dữ liệu đang sử dụng nằm ở `data/bep.sqlite`.

- **users** lưu id, tên, email duy nhất và mật khẩu đã băm.
- **recipes** lưu nội dung món, thời gian, khẩu phần, ảnh và nguồn. Một người có thể đăng nhiều món. owner tham chiếu users.id và để trống với món mẫu. Ảnh mẫu nằm trong public/img, ảnh tải lên được mã hóa Base64 trong cột image.
- **saved** nối users và recipes theo quan hệ nhiều–nhiều. Khóa chính ghép (uid, rid) ngăn lưu trùng. Khi xóa món, SQLite tự xóa các lượt lưu liên quan.

## 4. Kiểm tra phân quyền khi demo

Đăng món bằng tài khoản A. Mở cửa sổ ẩn danh, đăng nhập tài khoản B và xem cùng món đó. B có thể lưu yêu thích nhưng không có nút sửa. Truy cập trực tiếp đường dẫn sửa món của A bằng tài khoản B sẽ nhận lỗi 404.

Không chiếu nội dung thư mục data/sessions, mật khẩu hoặc thông tin cá nhân khi báo cáo.
