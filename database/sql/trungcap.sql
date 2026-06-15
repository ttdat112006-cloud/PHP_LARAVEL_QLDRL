-- ============================================================
-- 1. QUY TRÌNH DUYỆT NHIỀU CẤP
-- Sinh viên tự đánh giá -> BCS lớp xác nhận -> Cố vấn duyệt -> CTSV chốt
-- ============================================================

ALTER TABLE phieu_danh_gia
ADD COLUMN trang_thai_quy_trinh ENUM(
    'Nháp',
    'Sinh viên đã nộp',
    'Ban cán sự đã xác nhận',
    'Cố vấn đã duyệt',
    'CTSV đã chốt',
    'Đã khóa',
    'Trả về chỉnh sửa'
) DEFAULT 'Nháp' AFTER trang_thai;

ALTER TABLE phieu_danh_gia
ADD COLUMN ban_can_su_id INT NULL AFTER sv_id,
ADD COLUMN co_van_duyet_id INT NULL AFTER ban_can_su_id,
ADD COLUMN ctsv_chot_id INT NULL AFTER co_van_duyet_id,
ADD COLUMN ngay_bcs_xac_nhan DATETIME NULL,
ADD COLUMN ngay_co_van_duyet DATETIME NULL,
ADD COLUMN ngay_ctsv_chot DATETIME NULL;

ALTER TABLE phieu_danh_gia
ADD CONSTRAINT fk_phieu_bcs FOREIGN KEY (ban_can_su_id) REFERENCES users(id),
ADD CONSTRAINT fk_phieu_cv_duyet FOREIGN KEY (co_van_duyet_id) REFERENCES users(id),
ADD CONSTRAINT fk_phieu_ctsv_chot FOREIGN KEY (ctsv_chot_id) REFERENCES users(id);


CREATE TABLE lich_su_duyet_phieu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phieu_id INT NOT NULL,
    nguoi_duyet_id INT NOT NULL,

    cap_duyet ENUM(
        'Sinh viên nộp',
        'Ban cán sự xác nhận',
        'Cố vấn duyệt',
        'CTSV chốt',
        'Trả về chỉnh sửa'
    ) NOT NULL,

    hanh_dong ENUM('Nộp', 'Xác nhận', 'Duyệt', 'Chốt', 'Trả về') NOT NULL,
    ghi_chu TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (phieu_id) REFERENCES phieu_danh_gia(id) ON DELETE CASCADE,
    FOREIGN KEY (nguoi_duyet_id) REFERENCES users(id)
);



-- ============================================================
-- 2. KHIẾU NẠI SAU KHI CÓ KẾT QUẢ
-- Chỉ cho khiếu nại trong thời gian cho phép
-- Khiếu nại theo tiêu chí hoặc tổng điểm
-- ============================================================

CREATE TABLE thoi_gian_khieu_nai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dot_id INT NOT NULL,
    hoc_ky_id INT NULL,

    ngay_bat_dau DATETIME NOT NULL,
    ngay_ket_thuc DATETIME NOT NULL,

    trang_thai ENUM('Chưa mở', 'Đang mở', 'Đã đóng') DEFAULT 'Chưa mở',
    ghi_chu TEXT NULL,

    tao_boi INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (dot_id) REFERENCES dot_danh_gia(id),
    FOREIGN KEY (hoc_ky_id) REFERENCES hoc_ky(id),
    FOREIGN KEY (tao_boi) REFERENCES users(id)
);


ALTER TABLE khieu_nai
ADD COLUMN loai_khieu_nai ENUM('Theo tiêu chí', 'Tổng điểm') DEFAULT 'Theo tiêu chí' AFTER phieu_id,
ADD COLUMN tieu_chi_id INT NULL AFTER loai_khieu_nai,
ADD COLUMN diem_de_nghi DECIMAL(5,2) NULL AFTER noi_dung,
ADD COLUMN thoi_gian_khieu_nai_id INT NULL AFTER diem_de_nghi;

ALTER TABLE khieu_nai
ADD CONSTRAINT fk_kn_tieu_chi FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id),
ADD CONSTRAINT fk_kn_thoi_gian FOREIGN KEY (thoi_gian_khieu_nai_id) REFERENCES thoi_gian_khieu_nai(id);


CREATE TABLE lich_su_xu_ly_khieu_nai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    khieu_nai_id INT NOT NULL,
    nguoi_xu_ly_id INT NOT NULL,

    trang_thai_truoc VARCHAR(100) NULL,
    trang_thai_sau VARCHAR(100) NOT NULL,

    noi_dung_xu_ly TEXT NULL,
    diem_truoc DECIMAL(5,2) NULL,
    diem_sau DECIMAL(5,2) NULL,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (khieu_nai_id) REFERENCES khieu_nai(id) ON DELETE CASCADE,
    FOREIGN KEY (nguoi_xu_ly_id) REFERENCES users(id)
);



-- ============================================================
-- 3. KHÓA KẾT QUẢ / MỞ KHÓA ĐẶC BIỆT
-- ============================================================

ALTER TABLE phieu_danh_gia
ADD COLUMN da_khoa TINYINT(1) DEFAULT 0 AFTER trang_thai_quy_trinh,
ADD COLUMN khoa_luc DATETIME NULL,
ADD COLUMN khoa_boi INT NULL,
ADD COLUMN mo_khoa_luc DATETIME NULL,
ADD COLUMN mo_khoa_boi INT NULL,
ADD COLUMN ly_do_mo_khoa TEXT NULL;

ALTER TABLE phieu_danh_gia
ADD CONSTRAINT fk_phieu_khoa_boi FOREIGN KEY (khoa_boi) REFERENCES users(id),
ADD CONSTRAINT fk_phieu_mo_khoa_boi FOREIGN KEY (mo_khoa_boi) REFERENCES users(id);


CREATE TABLE lich_su_khoa_mo_ket_qua (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phieu_id INT NULL,
    dot_id INT NULL,
    lop_id INT NULL,
    khoa_id INT NULL,

    hanh_dong ENUM('Khóa', 'Mở khóa') NOT NULL,
    thuc_hien_boi INT NOT NULL,
    ly_do TEXT NULL,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (phieu_id) REFERENCES phieu_danh_gia(id),
    FOREIGN KEY (dot_id) REFERENCES dot_danh_gia(id),
    FOREIGN KEY (lop_id) REFERENCES lop(id),
    FOREIGN KEY (khoa_id) REFERENCES khoa(id),
    FOREIGN KEY (thuc_hien_boi) REFERENCES users(id)
);



-- ============================================================
-- 4. TỰ ĐỘNG XẾP LOẠI THEO NĂM HỌC
-- Admin cấu hình ngưỡng điểm
-- ============================================================

CREATE TABLE cau_hinh_xep_loai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nam_hoc_id INT NOT NULL,

    xep_loai ENUM('Xuất sắc', 'Tốt', 'Khá', 'Trung bình', 'Yếu') NOT NULL,
    diem_tu DECIMAL(5,2) NOT NULL,
    diem_den DECIMAL(5,2) NOT NULL,

    ghi_chu TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (nam_hoc_id) REFERENCES nam_hoc(id),

    UNIQUE KEY uq_xeploai_namhoc (nam_hoc_id, xep_loai)
);


ALTER TABLE phieu_danh_gia
ADD COLUMN tong_diem_cuoi DECIMAL(5,2) DEFAULT 0 AFTER tong_diem,
ADD COLUMN xep_loai_tu_dong ENUM(
    'Xuất sắc',
    'Tốt',
    'Khá',
    'Trung bình',
    'Yếu'
) NULL AFTER tong_diem_cuoi;



-- ============================================================
-- 5. LỊCH SỬ THAY ĐỔI ĐIỂM
-- Lưu ai sửa, sửa lúc nào, điểm trước/sau, lý do
-- ============================================================

CREATE TABLE lich_su_thay_doi_diem (
    id INT AUTO_INCREMENT PRIMARY KEY,

    phieu_id INT NOT NULL,
    chi_tiet_id INT NULL,
    tieu_chi_id INT NOT NULL,

    nguoi_sua_id INT NOT NULL,
    vai_tro_sua ENUM('Sinh viên', 'Ban cán sự', 'Cố vấn', 'CTSV', 'Admin') NOT NULL,

    diem_truoc DECIMAL(5,2) NULL,
    diem_sau DECIMAL(5,2) NULL,

    ly_do TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (phieu_id) REFERENCES phieu_danh_gia(id) ON DELETE CASCADE,
    FOREIGN KEY (chi_tiet_id) REFERENCES chi_tiet_danh_gia(id),
    FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id),
    FOREIGN KEY (nguoi_sua_id) REFERENCES users(id)
);




-- ============================================================
-- 6. DỮ LIỆU MẪU CẤU HÌNH XẾP LOẠI
-- ============================================================

INSERT INTO cau_hinh_xep_loai 
(nam_hoc_id, xep_loai, diem_tu, diem_den)
VALUES
(1, 'Xuất sắc', 90, 100),
(1, 'Tốt', 80, 89),
(1, 'Khá', 65, 79),
(1, 'Trung bình', 50, 64),
(1, 'Yếu', 0, 49);