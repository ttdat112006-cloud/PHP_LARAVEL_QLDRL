-- ============================================================
-- 1. QUẢN LÝ NĂM HỌC / HỌC KỲ
-- ============================================================

CREATE TABLE nam_hoc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_nam_hoc VARCHAR(20) NOT NULL UNIQUE, -- 2024-2025
    ten_nam_hoc VARCHAR(100) NOT NULL,
    nam_bat_dau YEAR NOT NULL,
    nam_ket_thuc YEAR NOT NULL,
    trang_thai TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE hoc_ky (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nam_hoc_id INT NOT NULL,
    ma_hoc_ky VARCHAR(20) NOT NULL UNIQUE, -- HK1_2024_2025
    ten_hoc_ky VARCHAR(100) NOT NULL,      -- Học kỳ 1
    thu_tu TINYINT NOT NULL,               -- 1, 2, 3
    ngay_bat_dau DATE,
    ngay_ket_thuc DATE,
    trang_thai TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (nam_hoc_id) REFERENCES nam_hoc(id),
    UNIQUE KEY uq_namhoc_hocky (nam_hoc_id, thu_tu)
);

-- Gắn đợt đánh giá với học kỳ
ALTER TABLE dot_danh_gia
ADD COLUMN hoc_ky_id INT NULL AFTER ten_dot,
ADD CONSTRAINT fk_dot_hoc_ky
FOREIGN KEY (hoc_ky_id) REFERENCES hoc_ky(id);


-- ============================================================
-- 2. IMPORT SINH VIÊN TỪ EXCEL
-- ============================================================

CREATE TABLE import_sinh_vien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_file VARCHAR(255) NOT NULL,
    duong_dan_file VARCHAR(500),
    tong_dong INT DEFAULT 0,
    so_dong_thanh_cong INT DEFAULT 0,
    so_dong_loi INT DEFAULT 0,
    trang_thai ENUM('Đang xử lý','Thành công','Có lỗi','Thất bại') DEFAULT 'Đang xử lý',
    import_boi INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (import_boi) REFERENCES users(id)
);

CREATE TABLE import_sinh_vien_chi_tiet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    import_id INT NOT NULL,

    ma_sv VARCHAR(20),
    ho_ten VARCHAR(150),
    email VARCHAR(150),
    so_dien_thoai VARCHAR(20),
    gioi_tinh VARCHAR(20),
    ngay_sinh DATE,

    ma_lop VARCHAR(20),
    ten_lop VARCHAR(100),
    ma_khoa VARCHAR(20),
    ten_khoa VARCHAR(150),

    trang_thai ENUM('Hợp lệ','Lỗi','Đã import') DEFAULT 'Hợp lệ',
    loi TEXT,

    user_id INT NULL,
    sinh_vien_id INT NULL,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (import_id) REFERENCES import_sinh_vien(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id)
);



-- ============================================================
-- 3. XUẤT BÁO CÁO EXCEL / PDF
-- ============================================================

CREATE TABLE bao_cao_xuat_file (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loai_bao_cao ENUM(
        'Danh sách điểm theo lớp',
        'Danh sách điểm theo khoa',
        'Danh sách điểm theo đợt',
        'Phiếu điểm cá nhân',
        'Thống kê xếp loại khoa',
        'Thống kê xếp loại toàn trường'
    ) NOT NULL,

    dinh_dang ENUM('Excel','PDF') NOT NULL,

    dot_id INT NULL,
    hoc_ky_id INT NULL,
    khoa_id INT NULL,
    lop_id INT NULL,
    sv_id INT NULL,

    ten_file VARCHAR(255),
    duong_dan_file VARCHAR(500),

    xuat_boi INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (dot_id) REFERENCES dot_danh_gia(id),
    FOREIGN KEY (hoc_ky_id) REFERENCES hoc_ky(id),
    FOREIGN KEY (khoa_id) REFERENCES khoa(id),
    FOREIGN KEY (lop_id) REFERENCES lop(id),
    FOREIGN KEY (sv_id) REFERENCES sinh_vien(id),
    FOREIGN KEY (xuat_boi) REFERENCES users(id)
);



-- ============================================================
-- 4. THÔNG BÁO TRONG HỆ THỐNG
-- ============================================================

ALTER TABLE thong_bao
ADD COLUMN dot_id INT NULL AFTER loai,
ADD COLUMN phieu_id INT NULL AFTER dot_id,
ADD COLUMN khieu_nai_id INT NULL AFTER phieu_id,
ADD COLUMN muc_do ENUM('Thường','Quan trọng','Khẩn cấp') DEFAULT 'Thường' AFTER noi_dung,
ADD COLUMN ngay_gui DATETIME DEFAULT CURRENT_TIMESTAMP AFTER gui_boi,
ADD COLUMN tu_dong TINYINT(1) DEFAULT 0 AFTER ngay_gui;

ALTER TABLE thong_bao
ADD CONSTRAINT fk_tb_dot FOREIGN KEY (dot_id) REFERENCES dot_danh_gia(id),
ADD CONSTRAINT fk_tb_phieu FOREIGN KEY (phieu_id) REFERENCES phieu_danh_gia(id),
ADD CONSTRAINT fk_tb_khieunai FOREIGN KEY (khieu_nai_id) REFERENCES khieu_nai(id);


-- ============================================================
-- 5. QUẢN LÝ MINH CHỨNG TỐT HƠN
-- ============================================================

ALTER TABLE minh_chung
ADD COLUMN ten_goc VARCHAR(255) NULL AFTER ten_file,
ADD COLUMN mime_type VARCHAR(100) NULL AFTER loai_file,
ADD COLUMN url_xem_truoc VARCHAR(500) NULL AFTER duong_dan,
ADD COLUMN ly_do_tu_choi TEXT NULL AFTER ghi_chu_duyet,
ADD COLUMN uploaded_by INT NULL AFTER ly_do_tu_choi;

ALTER TABLE minh_chung
ADD CONSTRAINT fk_minhchung_uploaded_by
FOREIGN KEY (uploaded_by) REFERENCES users(id);

CREATE INDEX idx_minh_chung_trang_thai ON minh_chung(trang_thai);
CREATE INDEX idx_minh_chung_tc ON minh_chung(tc_id);
CREATE INDEX idx_minh_chung_phieu ON minh_chung(phieu_id);



-- ============================================================
-- 6. DỮ LIỆU MẪU NĂM HỌC / HỌC KỲ
-- ============================================================

INSERT INTO nam_hoc (ma_nam_hoc, ten_nam_hoc, nam_bat_dau, nam_ket_thuc)
VALUES 
('2024-2025', 'Năm học 2024-2025', 2024, 2025),
('2025-2026', 'Năm học 2025-2026', 2025, 2026);

INSERT INTO hoc_ky (nam_hoc_id, ma_hoc_ky, ten_hoc_ky, thu_tu, ngay_bat_dau, ngay_ket_thuc)
VALUES
(1, 'HK1_2024_2025', 'Học kỳ 1 năm học 2024-2025', 1, '2024-09-01', '2025-01-15'),
(1, 'HK2_2024_2025', 'Học kỳ 2 năm học 2024-2025', 2, '2025-02-01', '2025-06-15'),
(2, 'HK1_2025_2026', 'Học kỳ 1 năm học 2025-2026', 1, '2025-09-01', '2026-01-15'),
(2, 'HK2_2025_2026', 'Học kỳ 2 năm học 2025-2026', 2, '2026-02-01', '2026-06-15');



