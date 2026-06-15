-- ============================================================
-- BỔ SUNG CSDL: PHÂN BỔ SỰ KIỆN THEO NGÀNH / KHOA / LỚP / CLB / BỘ PHẬN
-- Dùng chạy SAU file qlrl_database.sql và sau file bo_sung_csdl_bo_phan_qlrl.sql nếu có.
-- Mục tiêu:
-- 1) Sự kiện A có thể dành riêng cho ngành A, khoa A, lớp A, khóa học A, CLB A hoặc toàn trường.
-- 2) Một sự kiện có thể do nhiều bộ phận phối hợp tổ chức.
-- 3) Có thể gán người/bộ phận phụ trách check-in, duyệt minh chứng, duyệt điểm cộng.
-- 4) Có bảng đề xuất cộng điểm từ sự kiện để đồng bộ vào phiếu rèn luyện.
-- ============================================================

USE qlrl_sinhvien;

-- ============================================================
-- 1. BỔ SUNG BẢNG NGÀNH ĐÀO TẠO
-- Nếu dự án đã có bảng ngành trong migration Laravel thì không cần chạy phần này.
-- ============================================================
CREATE TABLE IF NOT EXISTS nganh_dao_tao (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_nganh        VARCHAR(30)  NOT NULL UNIQUE,
    ten_nganh       VARCHAR(200) NOT NULL,
    khoa_id         INT          NOT NULL,
    mo_ta           TEXT,
    trang_thai      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (khoa_id) REFERENCES khoa(id) ON DELETE CASCADE
) COMMENT 'Danh sách ngành đào tạo thuộc khoa';

-- Bổ sung ngành vào lớp và sinh viên để lọc sự kiện theo ngành.
-- MySQL 8.0.29+ hỗ trợ ADD COLUMN IF NOT EXISTS.
ALTER TABLE lop
    ADD COLUMN IF NOT EXISTS nganh_id INT NULL AFTER khoa_id,
    ADD INDEX IF NOT EXISTS idx_lop_nganh_id (nganh_id);

ALTER TABLE lop
    ADD CONSTRAINT fk_lop_nganh
    FOREIGN KEY IF NOT EXISTS (nganh_id) REFERENCES nganh_dao_tao(id) ON DELETE SET NULL;

ALTER TABLE sinh_vien
    ADD COLUMN IF NOT EXISTS nganh_id INT NULL AFTER khoa_id,
    ADD INDEX IF NOT EXISTS idx_sv_nganh_id (nganh_id);

ALTER TABLE sinh_vien
    ADD CONSTRAINT fk_sv_nganh
    FOREIGN KEY IF NOT EXISTS (nganh_id) REFERENCES nganh_dao_tao(id) ON DELETE SET NULL;

-- ============================================================
-- 2. ĐỐI TƯỢNG ÁP DỤNG CỦA SỰ KIỆN
-- Một sự kiện có thể áp dụng cho nhiều đối tượng:
-- VD: sự kiện A dành cho ngành CNTT + khóa 2024 + lớp 24CDTH1.
-- ============================================================
CREATE TABLE IF NOT EXISTS su_kien_doi_tuong (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    sk_id           INT NOT NULL,
    loai_doi_tuong  ENUM('TOAN_TRUONG','KHOA','NGANH','LOP','KHOA_HOC','CLB','BO_PHAN','SINH_VIEN') NOT NULL,
    khoa_id         INT NULL,
    nganh_id        INT NULL,
    lop_id          INT NULL,
    khoa_hoc_id     INT NULL,
    clb_id          INT NULL,
    bo_phan_id      INT NULL,
    sv_id           INT NULL,
    bat_buoc        TINYINT(1) NOT NULL DEFAULT 0,
    ghi_chu         TEXT,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sk_doi_tuong (sk_id, loai_doi_tuong, khoa_id, nganh_id, lop_id, khoa_hoc_id, clb_id, bo_phan_id, sv_id),
    INDEX idx_skdt_sk (sk_id),
    INDEX idx_skdt_khoa (khoa_id),
    INDEX idx_skdt_nganh (nganh_id),
    INDEX idx_skdt_lop (lop_id),
    INDEX idx_skdt_khoahoc (khoa_hoc_id),
    INDEX idx_skdt_clb (clb_id),
    FOREIGN KEY (sk_id)       REFERENCES su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (khoa_id)     REFERENCES khoa(id) ON DELETE CASCADE,
    FOREIGN KEY (nganh_id)    REFERENCES nganh_dao_tao(id) ON DELETE CASCADE,
    FOREIGN KEY (lop_id)      REFERENCES lop(id) ON DELETE CASCADE,
    FOREIGN KEY (khoa_hoc_id) REFERENCES khoa_hoc(id) ON DELETE CASCADE,
    FOREIGN KEY (clb_id)      REFERENCES cau_lac_bo(id) ON DELETE CASCADE,
    FOREIGN KEY (bo_phan_id)  REFERENCES bo_phan(id) ON DELETE CASCADE,
    FOREIGN KEY (sv_id)       REFERENCES sinh_vien(id) ON DELETE CASCADE
) COMMENT 'Giới hạn sự kiện theo toàn trường/khoa/ngành/lớp/khóa/CLB/bộ phận/sinh viên';

-- ============================================================
-- 3. BỘ PHẬN / ĐƠN VỊ PHỐI HỢP TỔ CHỨC SỰ KIỆN
-- VD: CLB IT là đơn vị chính, Khoa CNTT và Đoàn khoa là đơn vị phối hợp.
-- ============================================================
CREATE TABLE IF NOT EXISTS su_kien_don_vi_to_chuc (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    sk_id           INT NOT NULL,
    bo_phan_id      INT NULL,
    clb_id          INT NULL,
    khoa_id         INT NULL,
    vai_tro_to_chuc ENUM('Đơn vị chính','Phối hợp','Tài trợ','Giám sát','Duyệt điểm') NOT NULL DEFAULT 'Phối hợp',
    nguoi_phu_trach INT NULL,
    ghi_chu         TEXT,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sk_dv_to_chuc (sk_id, bo_phan_id, clb_id, khoa_id, vai_tro_to_chuc),
    FOREIGN KEY (sk_id)           REFERENCES su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (bo_phan_id)      REFERENCES bo_phan(id) ON DELETE SET NULL,
    FOREIGN KEY (clb_id)          REFERENCES cau_lac_bo(id) ON DELETE SET NULL,
    FOREIGN KEY (khoa_id)         REFERENCES khoa(id) ON DELETE SET NULL,
    FOREIGN KEY (nguoi_phu_trach) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Các đơn vị/bộ phận phối hợp tổ chức sự kiện';

-- ============================================================
-- 4. PHÂN CÔNG NGƯỜI XỬ LÝ TRONG SỰ KIỆN
-- VD: bạn A phụ trách check-in, cán bộ B duyệt minh chứng, CTSV chốt điểm.
-- ============================================================
CREATE TABLE IF NOT EXISTS phan_cong_xu_ly_su_kien (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    sk_id           INT NOT NULL,
    user_id         INT NOT NULL,
    bo_phan_id      INT NULL,
    nhiem_vu        ENUM('Tạo sự kiện','Check-in','Duyệt đăng ký','Duyệt minh chứng','Duyệt điểm cộng','Quản lý danh sách','Báo cáo') NOT NULL,
    tu_ngay         DATETIME NULL,
    den_ngay        DATETIME NULL,
    trang_thai      TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sk_user_nhiemvu (sk_id, user_id, nhiem_vu),
    FOREIGN KEY (sk_id)      REFERENCES su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bo_phan_id) REFERENCES bo_phan(id) ON DELETE SET NULL
) COMMENT 'Phân công nhân sự xử lý từng nghiệp vụ của sự kiện';

-- ============================================================
-- 5. ĐĂNG KÝ SỰ KIỆN CÓ TRẠNG THÁI DUYỆT RÕ RÀNG
-- Bảng gốc tham_gia_su_kien chỉ có xac_nhan, nên bổ sung bảng mở rộng.
-- ============================================================
CREATE TABLE IF NOT EXISTS dang_ky_su_kien_chi_tiet (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    tham_gia_id     INT NOT NULL UNIQUE,
    trang_thai      ENUM('Chờ duyệt','Đã duyệt','Từ chối','Đã check-in','Vắng mặt','Hoàn thành') NOT NULL DEFAULT 'Chờ duyệt',
    thoi_gian_checkin DATETIME NULL,
    hinh_thuc_checkin ENUM('QR','Thủ công','Import Excel') NULL,
    minh_chung_tham_gia VARCHAR(300) NULL,
    ghi_chu_duyet   TEXT,
    nguoi_duyet     INT NULL,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tham_gia_id) REFERENCES tham_gia_su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (nguoi_duyet) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Mở rộng trạng thái đăng ký/tham gia/check-in sự kiện';

-- ============================================================
-- 6. CẤU HÌNH ĐIỂM CỘNG CHO SỰ KIỆN
-- Mỗi sự kiện có thể cộng điểm vào một tiêu chí cụ thể.
-- ============================================================
CREATE TABLE IF NOT EXISTS su_kien_cau_hinh_diem (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    sk_id           INT NOT NULL,
    tieu_chi_id     INT NOT NULL,
    diem_cong       DECIMAL(5,2) NOT NULL DEFAULT 0,
    diem_toi_da     DECIMAL(5,2) NULL,
    dieu_kien_nhan_diem ENUM('Đã đăng ký','Đã duyệt','Đã check-in','Hoàn thành','Có minh chứng') NOT NULL DEFAULT 'Hoàn thành',
    tu_dong_cong    TINYINT(1) NOT NULL DEFAULT 0,
    ghi_chu         TEXT,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sk_tc_diem (sk_id, tieu_chi_id),
    FOREIGN KEY (sk_id)       REFERENCES su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id) ON DELETE CASCADE
) COMMENT 'Cấu hình điểm rèn luyện được cộng từ sự kiện';

-- ============================================================
-- 7. ĐỀ XUẤT / DUYỆT ĐIỂM CỘNG TỪ SỰ KIỆN CHO SINH VIÊN
-- Sau khi hoàn thành sự kiện, đơn vị tổ chức đề xuất điểm, CTSV/CV duyệt rồi mới cộng vào phiếu.
-- ============================================================
CREATE TABLE IF NOT EXISTS su_kien_diem_cong_sinh_vien (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    sk_id           INT NOT NULL,
    sv_id           INT NOT NULL,
    tieu_chi_id     INT NOT NULL,
    phieu_id        INT NULL,
    diem_de_xuat    DECIMAL(5,2) NOT NULL DEFAULT 0,
    diem_duyet      DECIMAL(5,2) NULL,
    trang_thai      ENUM('Chờ duyệt','CV đã duyệt','CTSV đã duyệt','Từ chối','Đã cộng vào phiếu') NOT NULL DEFAULT 'Chờ duyệt',
    nguoi_de_xuat   INT NULL,
    nguoi_duyet_cv  INT NULL,
    nguoi_duyet_ctsv INT NULL,
    ghi_chu         TEXT,
    ngay_de_xuat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_duyet_cv   DATETIME NULL,
    ngay_duyet_ctsv DATETIME NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sk_sv_tc (sk_id, sv_id, tieu_chi_id),
    INDEX idx_sk_diem_sv (sv_id),
    INDEX idx_sk_diem_phieu (phieu_id),
    FOREIGN KEY (sk_id)            REFERENCES su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (sv_id)            REFERENCES sinh_vien(id) ON DELETE CASCADE,
    FOREIGN KEY (tieu_chi_id)      REFERENCES tieu_chi(id) ON DELETE CASCADE,
    FOREIGN KEY (phieu_id)         REFERENCES phieu_danh_gia(id) ON DELETE SET NULL,
    FOREIGN KEY (nguoi_de_xuat)    REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (nguoi_duyet_cv)   REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (nguoi_duyet_ctsv) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Điểm cộng từ sự kiện cho từng sinh viên';

-- ============================================================
-- 8. VIEW GỢI Ý: DANH SÁCH SINH VIÊN ĐỦ ĐIỀU KIỆN THEO ĐỐI TƯỢNG SỰ KIỆN
-- Dùng để backend lấy danh sách sinh viên được phép đăng ký sự kiện.
-- ============================================================
CREATE OR REPLACE VIEW v_su_kien_sinh_vien_duoc_tham_gia AS
SELECT DISTINCT
    skdt.sk_id,
    sv.id AS sv_id,
    sv.ma_sv,
    sv.ho_ten,
    sv.khoa_id,
    sv.nganh_id,
    sv.lop_id,
    sv.khoa_hoc_id,
    skdt.loai_doi_tuong
FROM su_kien_doi_tuong skdt
JOIN sinh_vien sv ON
    skdt.loai_doi_tuong = 'TOAN_TRUONG'
    OR (skdt.loai_doi_tuong = 'KHOA' AND skdt.khoa_id = sv.khoa_id)
    OR (skdt.loai_doi_tuong = 'NGANH' AND skdt.nganh_id = sv.nganh_id)
    OR (skdt.loai_doi_tuong = 'LOP' AND skdt.lop_id = sv.lop_id)
    OR (skdt.loai_doi_tuong = 'KHOA_HOC' AND skdt.khoa_hoc_id = sv.khoa_hoc_id)
    OR (skdt.loai_doi_tuong = 'CLB' AND EXISTS (
        SELECT 1 FROM thanh_vien_clb tv
        WHERE tv.clb_id = skdt.clb_id
          AND tv.sv_id = sv.id
          AND tv.trang_thai = 1
    ))
    OR (skdt.loai_doi_tuong = 'SINH_VIEN' AND skdt.sv_id = sv.id);

-- ============================================================
-- 9. DỮ LIỆU MẪU NGÀNH ĐÀO TẠO
-- Có thể sửa lại tên theo trường của bạn.
-- ============================================================
INSERT INTO nganh_dao_tao (ma_nganh, ten_nganh, khoa_id, mo_ta)
SELECT 'CNTT', 'Công nghệ thông tin', k.id, 'Ngành Công nghệ thông tin'
FROM khoa k
WHERE k.ma_khoa IN ('CNTT','K_CNTT','IT')
LIMIT 1
ON DUPLICATE KEY UPDATE ten_nganh = VALUES(ten_nganh), khoa_id = VALUES(khoa_id);

-- ============================================================
-- 10. VÍ DỤ GÁN SỰ KIỆN CHO NGÀNH
-- Thay :sk_id và :nganh_id bằng id thật trong Laravel Controller.
-- INSERT INTO su_kien_doi_tuong (sk_id, loai_doi_tuong, nganh_id, bat_buoc)
-- VALUES (:sk_id, 'NGANH', :nganh_id, 0);
-- ============================================================
