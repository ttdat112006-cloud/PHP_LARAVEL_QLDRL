# Hệ thống Quản lý & Tự động hóa Điểm rèn luyện Sinh viên (Laravel)

Hệ thống Quản lý và Tự động hóa Điểm rèn luyện Sinh viên là giải pháp thay thế quy trình chấm điểm thủ công bằng giấy hoặc Excel truyền thống. Hệ thống tích hợp khả năng tự động tính điểm chuyên cần, học tập, hành vi từ dữ liệu lớp học phần, điểm danh sự kiện bằng mã QR động bảo mật thời gian thực và quản lý minh chứng tự khai qua luồng duyệt 4 bước nghiêm ngặt.

---

## 🌟 Tính năng Nổi bật

1. **Tự động hóa Tính điểm (Source 1 - Học tập & Nề nếp)**:
   * Hệ thống tự động đồng bộ kết quả học tập (GPA) để quy đổi điểm tương ứng.
   * Giảng viên bộ môn chỉ nhập số buổi vắng và báo cáo vi phạm lớp học phần, hệ thống tự động trừ điểm chuyên cần và quy chế thi học kỳ theo thuật toán thông minh tại `ScoreIntegrationService`.
2. **Điểm danh QR động Realtime (Source 2 - Phong trào & Hoạt động)**:
   * Ban tổ chức sự kiện trình chiếu mã QR động trên màn hình máy chiếu, tự động thay đổi sau mỗi **10 giây**.
   * Mã QR mang token bảo mật có thời gian sống (TTL) **15 giây** đệm để hỗ trợ sinh viên quét trong điều kiện mạng chậm nhưng ngăn chặn tuyệt đối việc chụp ảnh QR gửi cho nhau điểm danh hộ.
   * Tự động lọc đối tượng sinh viên đủ điều kiện tham gia dựa trên Hệ đào tạo (Cao đẳng, Trung cấp, Liên thông) và Khoa/Ngành học.
3. **Nộp Minh chứng Tự khai (Source 3 - Minh chứng ngoài)**:
   * Sinh viên tải lên các file minh chứng (ảnh chụp, PDF chứng nhận hiến máu, hoạt động tình nguyện ngoài trường) kèm giải trình chi tiết.
4. **Quy trình Phê duyệt Phiếu điểm 4 Bước**:
   * **Bước 1**: Sinh viên tự đánh giá và nộp phiếu lên cấp lớp.
   * **Bước 2**: Ban cán sự lớp họp đánh giá và chốt điểm cấp Lớp.
   * **Bước 3**: Cố vấn học tập (CVHT) rà soát, điều chỉnh và chốt điểm cấp Cố vấn.
   * **Bước 4**: Phòng Công tác Sinh viên (PCTSV) phê duyệt chung toàn trường, xuất báo cáo và khóa/chốt điểm chính thức học kỳ.

---

## 🛠️ Kiến trúc & Công nghệ Sử dụng

* **Backend**: Laravel 11.x (PHP 8.3+)
* **Database**: MySQL với 33 Models tiếng Việt hoàn chỉnh cấu trúc quan hệ.
* **Security & API**: Laravel Sanctum xác thực token API cho client ngoài (như Angular/Mobile).
* **Giao diện**: Laravel Blade Template với thiết kế **Glassmorphism** cao cấp, mượt mà và trực quan:
  * Sử dụng Google Font: **Outfit**
  * Icons: **FontAwesome v6**
  * Custom Vanilla CSS với hệ màu HSL Tailored và hiệu ứng bóng mờ cao cấp.

---

## 🔑 Tài khoản Demo (Mật khẩu mặc định: `password`)

Hệ thống đã được nạp dữ liệu mẫu tiêu chuẩn của Trường Cao đẳng Công nghệ thông tin TP. HCM (CDCNTT) cho Học kỳ 1 năm học 2025-2026.

| Vai trò | Email đăng nhập | Họ và tên | Phạm vi quản lý / Nhiệm vụ chính |
| :--- | :--- | :--- | :--- |
| **Quản trị hệ thống** | `admin@itc.edu.vn` | Quản trị viên | Cấu hình tham số và cấp phát tài khoản toàn trường. |
| **Phòng CTSV (Trường)** | `pctsv@itc.edu.vn` | Lê Văn Quyết | Tạo kỳ chấm điểm, duyệt bài đăng sự kiện, duyệt minh chứng cấp trường, khóa điểm chính thức. |
| **Cố vấn học tập (CVHT)** | `covan@itc.edu.vn` | Nguyễn Cố Vấn | Quản lý lớp `CD-CNTT-21A`, duyệt phiếu điểm rèn luyện của sinh viên trong lớp, duyệt minh chứng cấp cố vấn. |
| **Giảng viên bộ môn** | `giangvien@itc.edu.vn` | Trần Bộ Môn | Giảng dạy học phần, nhập số tiết vắng, báo cáo vi phạm học vụ của sinh viên. |
| **Lớp trưởng (Ban cán sự)** | `bancansu@itc.edu.vn` | Phạm Lớp Trưởng | Duyệt điểm rèn luyện cấp Lớp cho các thành viên lớp `CD-CNTT-21A` (Mã SV: `SV001`). |
| **Sinh viên** | `sinhvien@itc.edu.vn` | Nguyễn Sinh Viên | Xem quy chế, đăng ký sự kiện, quét mã QR điểm danh, tự đánh giá, gửi minh chứng hiến máu (Mã SV: `SV002`). |

---

## 📁 Mô tả Cấu trúc Mã nguồn (Source Code Review)

### 1. Dịch vụ Tích hợp & Tự động hóa Điểm
*   **[ScoreIntegrationService.php](file:///C:/laragon/www/laravel/app/Services/ScoreIntegrationService.php)**: Logic cốt lõi tính toán điểm gợi ý của hệ thống. Đồng bộ điểm GPA học phần, tự động quét số tiết vắng mặt trên tổng số tiết học phần để tính điểm chuyên cần (tiêu chí I.3), trừ điểm quy chế thi nếu có báo cáo vi phạm (tiêu chí I.4).

### 2. Các Controller Xử lý Nghiệp vụ
*   **[WebAuthController.php](file:///C:/laragon/www/laravel/app/Http/Controllers/WebAuthController.php)**: Quản lý phiên đăng nhập Web và tự động điều phối người dùng về đúng trang Dashboard theo vai trò.
*   **[WebViewController.php](file:///C:/laragon/www/laravel/app/Http/Controllers/WebViewController.php)**: Trả về các trang dashboard tương tác động cho Sinh viên, Ban cán sự lớp, Cố vấn học tập, Phòng CTSV và trang chi tiết duyệt phiếu điểm.
*   **[StudentScoreController.php](file:///C:/laragon/www/laravel/app/Http/Controllers/StudentScoreController.php)**: Quản lý quy trình 4 bước duyệt phiếu điểm. Hỗ trợ lưu nháp, nộp phiếu của sinh viên, chốt điểm cấp lớp, cấp cố vấn và khóa điểm cấp trường.
*   **[MinhChungController.php](file:///C:/laragon/www/laravel/app/Http/Controllers/MinhChungController.php)**: Quản lý việc tải lên nhiều file minh chứng của sinh viên, luồng duyệt minh chứng 3 cấp.
*   **[QrCheckinController.php](file:///C:/laragon/www/laravel/app/Http/Controllers/QrCheckinController.php)**: Xử lý logic sinh mã QR luân phiên 10 giây/lần ở BTC và xác thực tọa độ GPS/IP khi sinh viên quét mã.
*   **[SuKienController.php](file:///C:/laragon/www/laravel/app/Http/Controllers/SuKienController.php)**: Quản lý bài đăng sự kiện từ khi BTC khởi tạo -> Phòng CTSV phê duyệt hiển thị -> Sinh viên thuộc đối tượng đăng ký tham gia.

### 3. Giao diện Người dùng (Blade Views)
*   **[portal.blade.php](file:///C:/laragon/www/laravel/resources/views/layouts/portal.blade.php)**: Layout portal dùng chung với thiết kế Glassmorphism cao cấp, Responsive di động tốt.
*   **[student/dashboard.blade.php](file:///C:/laragon/www/laravel/resources/views/student/dashboard.blade.php)**: Bảng tự chấm điểm rèn luyện học kỳ, quét QR camera trực quan, nộp minh chứng hoạt động xã hội.
*   **[monitor/dashboard.blade.php](file:///C:/laragon/www/laravel/resources/views/monitor/dashboard.blade.php)**: Giao diện ban cán sự lớp thống kê tiến độ nộp phiếu của lớp, duyệt minh chứng cấp lớp.
*   **[advisor/dashboard.blade.php](file:///C:/laragon/www/laravel/resources/views/advisor/dashboard.blade.php)**: Giao diện cố vấn học tập rà soát, đánh giá lớp cố vấn, chốt điểm cấp cố vấn.
*   **[pctsv/dashboard.blade.php](file:///C:/laragon/www/laravel/resources/views/pctsv/dashboard.blade.php)**: Trung tâm điều phối của trường duyệt bài đăng sự kiện, chốt khóa điểm.
*   **[review-sheet.blade.php](file:///C:/laragon/www/laravel/resources/views/shared/review-sheet.blade.php)**: Tệp dùng chung hiển thị bảng điểm 5 cột chi tiết hỗ trợ người phê duyệt nhập điểm trực tiếp.

---

## 🚀 Hướng dẫn Cài đặt & Khởi chạy Dự án

### Bước 1: Clone dự án và truy cập thư mục nguồn
```bash
git clone <url_repo>
cd laravel
```

### Bước 2: Cài đặt các gói phụ thuộc (Dependencies)
```bash
composer install
npm install
```

### Bước 3: Cấu hình môi trường (`.env`)
Sao chép file `.env.example` thành `.env`:
```bash
cp .env.example .env
```
Cập nhật thông tin kết nối Cơ sở dữ liệu MySQL phù hợp với máy của bạn:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 4: Tạo khóa bảo mật ứng dụng
```bash
php artisan key:generate
```

### Bước 5: Di chuyển Cơ sở dữ liệu và nạp Dữ liệu mẫu (Seeders)
```bash
php artisan migrate:fresh --seed
```
*Lưu ý: Lệnh này sẽ khởi tạo 33 bảng dữ liệu quan hệ đồng thời nạp toàn bộ cây tiêu chí ĐGRL CDCNTT và các tài khoản demo nêu trên.*

### Bước 6: Khởi chạy Máy chủ phát triển
```bash
php artisan serve
```
Mở trình duyệt truy cập: [http://127.0.0.1:8000](http://127.0.0.1:8000). Hệ thống sẽ tự động chuyển hướng bạn đến trang Đăng nhập (`/login`).

---

## 🧪 Kịch bản Kiểm thử Tự động (Integration Verification)

Dự án cung cấp một kịch bản test tích hợp toàn diện chạy giả lập qua CLI để kiểm tra tính toàn vẹn của logic nghiệp vụ:
```bash
php -f C:\Users\trant\.gemini\antigravity\scratch\test_apis.php
```
Kịch bản này tự động thực hiện:
1. Đăng ký thông tin học tập và số tiết vắng học phần.
2. Gọi `ScoreIntegrationService` để tự động tổng hợp điểm gợi ý.
3. BTC tạo bài đăng sự kiện và PCTSV duyệt bài.
4. Sinh viên đăng ký và quét QR điểm danh, BTC duyệt điểm danh thành công.
5. Sinh viên nộp minh chứng hiến máu -> Lớp trưởng duyệt -> Cố vấn duyệt -> PCTSV duyệt chốt.
6. Chốt khóa và xếp loại kết quả điểm rèn luyện chính thức của sinh viên.
