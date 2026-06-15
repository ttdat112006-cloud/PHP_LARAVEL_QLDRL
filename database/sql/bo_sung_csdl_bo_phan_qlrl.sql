-- ============================================================
-- BỔ SUNG CSDL CHO CÁC BỘ PHẬN KHÁC TRONG HỆ THỐNG QLĐRL
-- Dùng để chạy SAU file database/sql/qlrl_database.sql hiện tại
-- Mục tiêu: Admin cấp quyền chức năng cho Khoa, Bộ môn, Đoàn-Hội, CLB, CTSV, Cố vấn...
-- ============================================================

USE qlrl_sinhvien;

-- ============================================================
-- 1. MỞ RỘNG VAI TRÒ HỆ THỐNG
-- ============================================================

INSERT INTO roles (ma_role, ten_role, mo_ta) VALUES
('KHOA',        'Cán bộ khoa',              'Theo dõi sinh viên, lớp, kết quả ĐRL thuộc khoa'),
('DOAN_HOI',    'Cán bộ Đoàn - Hội',        'Tạo/chấm sự kiện, xác nhận hoạt động Đoàn - Hội'),
('CLB_MANAGER', 'Ban chủ nhiệm CLB',         'Tạo sự kiện CLB, xác nhận sinh viên tham gia'),
('BO_MON',      'Cán bộ bộ môn',            'Theo dõi lớp/sinh viên thuộc bộ môn'),
('PHONG_BAN',   'Cán bộ phòng ban khác',    'Phối hợp xác nhận hoạt động và minh chứng')
ON DUPLICATE KEY UPDATE ten_role = VALUES(ten_role), mo_ta = VALUES(mo_ta);

-- ============================================================
-- 2. CƠ CẤU BỘ PHẬN / ĐƠN VỊ TRONG TRƯỜNG
-- ============================================================

CREATE TABLE IF NOT EXISTS bo_phan (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_bo_phan      VARCHAR(30)  NOT NULL UNIQUE,
    ten_bo_phan     VARCHAR(200) NOT NULL,
    loai_bo_phan    ENUM('Khoa','Bộ môn','Phòng ban','Đoàn - Hội','CLB','Khác') NOT NULL,
    khoa_id         INT NULL,
    clb_id          INT NULL,
    bo_phan_cha_id  INT NULL,
    mo_ta           TEXT,
    trang_thai      TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (khoa_id) REFERENCES khoa(id) ON DELETE SET NULL,
    FOREIGN KEY (clb_id) REFERENCES cau_lac_bo(id) ON DELETE SET NULL,
    FOREIGN KEY (bo_phan_cha_id) REFERENCES bo_phan(id) ON DELETE SET NULL
) COMMENT 'Danh sách đơn vị/bộ phận tham gia quản lý điểm rèn luyện';

CREATE TABLE IF NOT EXISTS chuc_vu_bo_phan (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_chuc_vu      VARCHAR(30) NOT NULL UNIQUE,
    ten_chuc_vu     VARCHAR(150) NOT NULL,
    mo_ta           TEXT,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) COMMENT 'Chức vụ trong từng bộ phận';

CREATE TABLE IF NOT EXISTS user_bo_phan (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    bo_phan_id      INT NOT NULL,
    chuc_vu_id      INT NULL,
    tu_ngay         DATE NOT NULL,
    den_ngay        DATE NULL,
    trang_thai      TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_bo_phan (user_id, bo_phan_id, tu_ngay),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bo_phan_id) REFERENCES bo_phan(id) ON DELETE CASCADE,
    FOREIGN KEY (chuc_vu_id) REFERENCES chuc_vu_bo_phan(id) ON DELETE SET NULL
) COMMENT 'Gán người dùng vào bộ phận/chức vụ cụ thể';

-- ============================================================
-- 3. ADMIN CẤP QUYỀN RIÊNG CHO TỪNG NGƯỜI / BỘ PHẬN
-- ============================================================

CREATE TABLE IF NOT EXISTS user_permissions (
    user_id         INT NOT NULL,
    permission_id   INT NOT NULL,
    duoc_cap        TINYINT(1) NOT NULL DEFAULT 1,
    cap_boi         INT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, permission_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    FOREIGN KEY (cap_boi) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Quyền riêng cho từng user, dùng khi Admin cấp quyền vượt role';

CREATE TABLE IF NOT EXISTS bo_phan_permissions (
    bo_phan_id      INT NOT NULL,
    permission_id   INT NOT NULL,
    cap_boi         INT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (bo_phan_id, permission_id),
    FOREIGN KEY (bo_phan_id) REFERENCES bo_phan(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    FOREIGN KEY (cap_boi) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Quyền mặc định theo bộ phận';

CREATE TABLE IF NOT EXISTS pham_vi_quyen (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    permission_id   INT NOT NULL,
    pham_vi         ENUM('Toàn trường','Khoa','Lớp','CLB','Sự kiện','Cá nhân') NOT NULL,
    khoa_id         INT NULL,
    lop_id          INT NULL,
    clb_id          INT NULL,
    su_kien_id      INT NULL,
    cap_boi         INT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    FOREIGN KEY (khoa_id) REFERENCES khoa(id) ON DELETE CASCADE,
    FOREIGN KEY (lop_id) REFERENCES lop(id) ON DELETE CASCADE,
    FOREIGN KEY (clb_id) REFERENCES cau_lac_bo(id) ON DELETE CASCADE,
    FOREIGN KEY (su_kien_id) REFERENCES su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (cap_boi) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Giới hạn phạm vi quyền: toàn trường/khoa/lớp/CLB/sự kiện';

-- ============================================================
-- 4. QUY TRÌNH DUYỆT SỰ KIỆN / HOẠT ĐỘNG
-- ============================================================

CREATE TABLE IF NOT EXISTS yeu_cau_su_kien (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_yc           VARCHAR(30) NOT NULL UNIQUE,
    ten_su_kien     VARCHAR(200) NOT NULL,
    mo_ta           TEXT,
    loai_su_kien    ENUM('CLB','Đoàn - Hội','Khoa','Trường','Khác') NOT NULL,
    bo_phan_id      INT NULL,
    clb_id          INT NULL,
    khoa_id         INT NULL,
    nguoi_gui       INT NOT NULL,
    ngay_to_chuc    DATETIME NOT NULL,
    dia_diem        VARCHAR(300),
    diem_cong_du_kien DECIMAL(5,2) DEFAULT 0,
    trang_thai      ENUM('Nháp','Chờ duyệt','Đã duyệt','Từ chối','Đã tạo sự kiện') NOT NULL DEFAULT 'Nháp',
    ly_do_tu_choi   TEXT,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bo_phan_id) REFERENCES bo_phan(id) ON DELETE SET NULL,
    FOREIGN KEY (clb_id) REFERENCES cau_lac_bo(id) ON DELETE SET NULL,
    FOREIGN KEY (khoa_id) REFERENCES khoa(id) ON DELETE SET NULL,
    FOREIGN KEY (nguoi_gui) REFERENCES users(id)
) COMMENT 'Yêu cầu tạo sự kiện do CLB/Khoa/Đoàn-Hội gửi lên';

CREATE TABLE IF NOT EXISTS phe_duyet_yeu_cau (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    yeu_cau_id      INT NOT NULL,
    buoc_duyet      INT NOT NULL,
    bo_phan_duyet_id INT NULL,
    nguoi_duyet     INT NULL,
    trang_thai      ENUM('Chờ duyệt','Đã duyệt','Từ chối') NOT NULL DEFAULT 'Chờ duyệt',
    ghi_chu         TEXT,
    ngay_duyet      DATETIME NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (yeu_cau_id) REFERENCES yeu_cau_su_kien(id) ON DELETE CASCADE,
    FOREIGN KEY (bo_phan_duyet_id) REFERENCES bo_phan(id) ON DELETE SET NULL,
    FOREIGN KEY (nguoi_duyet) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Các bước phê duyệt yêu cầu sự kiện';

-- ============================================================
-- 5. CHẤM ĐIỂM / CỘNG ĐIỂM TỪ HOẠT ĐỘNG SỰ KIỆN
-- ============================================================

CREATE TABLE IF NOT EXISTS diem_hoat_dong (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    sv_id           INT NOT NULL,
    sk_id           INT NULL,
    yeu_cau_id      INT NULL,
    tc_id           INT NULL,
    diem_cong       DECIMAL(5,2) NOT NULL DEFAULT 0,
    ly_do           TEXT,
    trang_thai      ENUM('Chờ xác nhận','Đã xác nhận','Từ chối') NOT NULL DEFAULT 'Chờ xác nhận',
    xac_nhan_boi    INT NULL,
    ngay_xac_nhan   DATETIME NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sv_id) REFERENCES sinh_vien(id) ON DELETE CASCADE,
    FOREIGN KEY (sk_id) REFERENCES su_kien(id) ON DELETE SET NULL,
    FOREIGN KEY (yeu_cau_id) REFERENCES yeu_cau_su_kien(id) ON DELETE SET NULL,
    FOREIGN KEY (tc_id) REFERENCES tieu_chi(id) ON DELETE SET NULL,
    FOREIGN KEY (xac_nhan_boi) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Điểm cộng rèn luyện từ hoạt động/sự kiện';

-- ============================================================
-- 6. BỔ SUNG QUYỀN CHỨC NĂNG CHO CÁC BỘ PHẬN
-- ============================================================

INSERT INTO permissions (ma_permission, ten_permission, module) VALUES
('USER.PERMISSION_GRANT', 'Cấp quyền chức năng cho người dùng', 'USER'),
('BOPHAN.VIEW',           'Xem danh sách bộ phận', 'BOPHAN'),
('BOPHAN.CREATE',         'Thêm bộ phận', 'BOPHAN'),
('BOPHAN.EDIT',           'Sửa bộ phận', 'BOPHAN'),
('BOPHAN.DELETE',         'Xóa bộ phận', 'BOPHAN'),
('BOPHAN.ASSIGN_USER',    'Gán người dùng vào bộ phận', 'BOPHAN'),
('EVENT.REQUEST_CREATE',  'Gửi yêu cầu tạo sự kiện', 'EVENT'),
('EVENT.APPROVE',         'Duyệt yêu cầu sự kiện', 'EVENT'),
('EVENT.CREATE',          'Tạo sự kiện chính thức', 'EVENT'),
('EVENT.EDIT',            'Sửa sự kiện', 'EVENT'),
('EVENT.CONFIRM_JOIN',    'Xác nhận sinh viên tham gia sự kiện', 'EVENT'),
('DIEMHD.CONFIRM',        'Xác nhận điểm hoạt động', 'DIEMHD'),
('KHOA.SV_VIEW',          'Khoa xem sinh viên thuộc khoa', 'KHOA'),
('KHOA.REPORT_VIEW',      'Khoa xem báo cáo thuộc khoa', 'KHOA'),
('CLB.MEMBER_MANAGE',     'Quản lý thành viên CLB', 'CLB')
ON DUPLICATE KEY UPDATE ten_permission = VALUES(ten_permission), module = VALUES(module);

-- ============================================================
-- 7. DỮ LIỆU MẪU BỘ PHẬN
-- ============================================================

INSERT INTO chuc_vu_bo_phan (ma_chuc_vu, ten_chuc_vu, mo_ta) VALUES
('TRUONG_BP', 'Trưởng bộ phận', 'Người phụ trách chính của bộ phận'),
('PHO_BP',    'Phó bộ phận',    'Người phụ trách phụ'),
('NHAN_VIEN', 'Nhân viên',      'Thành viên xử lý nghiệp vụ'),
('CHU_NHIEM', 'Chủ nhiệm',      'Chủ nhiệm CLB'),
('PHO_CN',    'Phó chủ nhiệm',  'Phó chủ nhiệm CLB')
ON DUPLICATE KEY UPDATE ten_chuc_vu = VALUES(ten_chuc_vu), mo_ta = VALUES(mo_ta);

INSERT INTO bo_phan (ma_bo_phan, ten_bo_phan, loai_bo_phan, mo_ta) VALUES
('CTSV',      'Phòng Công tác Sinh viên', 'Phòng ban', 'Quản lý chính nghiệp vụ điểm rèn luyện'),
('DOAN_HOI',  'Đoàn Thanh niên - Hội Sinh viên', 'Đoàn - Hội', 'Quản lý hoạt động Đoàn Hội, sự kiện, phong trào'),
('PHONG_DT',  'Phòng Đào tạo', 'Phòng ban', 'Phối hợp dữ liệu lớp, khóa học, sinh viên'),
('PHONG_KT',  'Phòng Khảo thí', 'Phòng ban', 'Phối hợp xác nhận dữ liệu khi cần')
ON DUPLICATE KEY UPDATE ten_bo_phan = VALUES(ten_bo_phan), loai_bo_phan = VALUES(loai_bo_phan), mo_ta = VALUES(mo_ta);

-- ============================================================
-- 8. INDEX TỐI ƯU
-- ============================================================

CREATE INDEX idx_user_bo_phan_user ON user_bo_phan(user_id);
CREATE INDEX idx_user_bo_phan_bp ON user_bo_phan(bo_phan_id);
CREATE INDEX idx_pham_vi_user_permission ON pham_vi_quyen(user_id, permission_id);
CREATE INDEX idx_yc_su_kien_status ON yeu_cau_su_kien(trang_thai);
CREATE INDEX idx_diem_hd_sv ON diem_hoat_dong(sv_id);
CREATE INDEX idx_diem_hd_status ON diem_hoat_dong(trang_thai);
