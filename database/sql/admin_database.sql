-- ============================================================
-- HỆ THỐNG QUẢN LÝ ĐIỂM RÈN LUYỆN SINH VIÊN
-- SQL Script - Phần ADMIN (MySQL)
-- Laravel Compatible - UTF8MB4
-- ============================================================

CREATE DATABASE IF NOT EXISTS qlrl_sinhvien
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE qlrl_sinhvien;

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. BẢNG KHOA
-- ============================================================
CREATE TABLE IF NOT EXISTS khoa (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_khoa    VARCHAR(150) NOT NULL,
    ma_khoa     VARCHAR(20)  NOT NULL UNIQUE,
    mo_ta       TEXT         NULL,
    kich_hoat   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. BẢNG LỚP
-- ============================================================
CREATE TABLE IF NOT EXISTS lop (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_lop      VARCHAR(20)  NOT NULL UNIQUE,
    ten_lop     VARCHAR(100) NOT NULL,
    khoa_id     INT UNSIGNED NOT NULL,
    nien_khoa   VARCHAR(20)  NOT NULL COMMENT 'VD: 2022-2026',
    kich_hoat   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL,
    CONSTRAINT fk_lop_khoa FOREIGN KEY (khoa_id) REFERENCES khoa(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. BẢNG VAI TRÒ (ROLES)
-- ============================================================
CREATE TABLE IF NOT EXISTS roles (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50)  NOT NULL UNIQUE COMMENT 'admin | phong_ctsv | giao_vien | ban_can_su | sinh_vien',
    display_name VARCHAR(100) NOT NULL,
    mo_ta       TEXT         NULL,
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. BẢNG QUYỀN HẠN (PERMISSIONS)
-- ============================================================
CREATE TABLE IF NOT EXISTS permissions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE COMMENT 'VD: user.create | user.edit | diem.duyet',
    display_name VARCHAR(150) NOT NULL,
    nhom        VARCHAR(50)  NOT NULL COMMENT 'Nhóm chức năng: user | diem | bao_cao | he_thong',
    mo_ta       TEXT         NULL,
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. BẢNG PHÂN QUYỀN CHO VAI TRÒ (role_has_permissions)
-- ============================================================
CREATE TABLE IF NOT EXISTS role_has_permissions (
    role_id       INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    CONSTRAINT fk_rhp_role       FOREIGN KEY (role_id)       REFERENCES roles(id)       ON DELETE CASCADE,
    CONSTRAINT fk_rhp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. BẢNG NGƯỜI DÙNG (USERS)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ho_ten          VARCHAR(150) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP  NULL,
    password        VARCHAR(255) NOT NULL,
    so_dien_thoai   VARCHAR(15)  NULL,
    avatar          VARCHAR(255) NULL,
    role_id         INT UNSIGNED NOT NULL,
    lop_id          INT UNSIGNED NULL,
    khoa_id         INT UNSIGNED NULL,
    kich_hoat       TINYINT(1)   NOT NULL DEFAULT 1,
    remember_token  VARCHAR(100) NULL,
    last_login_at   TIMESTAMP    NULL,
    created_at      TIMESTAMP    NULL,
    updated_at      TIMESTAMP    NULL,
    CONSTRAINT fk_users_role  FOREIGN KEY (role_id)  REFERENCES roles(id)  ON DELETE RESTRICT,
    CONSTRAINT fk_users_lop   FOREIGN KEY (lop_id)   REFERENCES lop(id)    ON DELETE SET NULL,
    CONSTRAINT fk_users_khoa  FOREIGN KEY (khoa_id)  REFERENCES khoa(id)   ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. BẢNG QUYỀN RIÊNG CHO TỪNG USER (user_has_permissions)
--    Cho phép Admin cấp thêm / thu hồi quyền ngoài role
-- ============================================================
CREATE TABLE IF NOT EXISTS user_has_permissions (
    user_id       INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    granted       TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '1=cấp thêm, 0=thu hồi',
    created_at    TIMESTAMP    NULL,
    PRIMARY KEY (user_id, permission_id),
    CONSTRAINT fk_uhp_user       FOREIGN KEY (user_id)       REFERENCES users(id)       ON DELETE CASCADE,
    CONSTRAINT fk_uhp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 8. BẢNG NĂM HỌC / HỌC KỲ
-- ============================================================
CREATE TABLE IF NOT EXISTS hoc_ky (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_hoc_ky  VARCHAR(100) NOT NULL,
    nam_hoc     YEAR         NOT NULL COMMENT 'Năm bắt đầu: VD 2024',
    ky_hoc      TINYINT      NOT NULL COMMENT '1 | 2 | 3 (hè)',
    bat_dau     DATE         NOT NULL,
    ket_thuc    DATE         NOT NULL,
    trang_thai  ENUM('chuan_bi','dang_mo','da_dong') NOT NULL DEFAULT 'chuan_bi',
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL,
    UNIQUE KEY uq_hoc_ky (nam_hoc, ky_hoc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 9. BẢNG TIÊU CHÍ CHẤM ĐIỂM
-- ============================================================
CREATE TABLE IF NOT EXISTS tieu_chi (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_tieu_chi   VARCHAR(20)  NOT NULL UNIQUE,
    ten_tieu_chi  VARCHAR(200) NOT NULL,
    nhom          VARCHAR(100) NOT NULL COMMENT 'VD: Học tập | Đạo đức | Hoạt động | Chấp hành',
    mo_ta         TEXT         NULL,
    diem_toi_da   TINYINT      NOT NULL DEFAULT 100,
    diem_toi_thieu TINYINT     NOT NULL DEFAULT 0,
    thu_tu        TINYINT      NOT NULL DEFAULT 0 COMMENT 'Thứ tự hiển thị',
    kich_hoat     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    TIMESTAMP    NULL,
    updated_at    TIMESTAMP    NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 10. BẢNG CẤU HÌNH HỆ THỐNG (SETTINGS)
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key`       VARCHAR(100) NOT NULL UNIQUE,
    `value`     TEXT         NULL,
    nhom        VARCHAR(50)  NOT NULL DEFAULT 'general',
    mo_ta       VARCHAR(255) NULL,
    updated_by  INT UNSIGNED NULL,
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL,
    CONSTRAINT fk_settings_user FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 11. BẢNG NHẬT KÝ HOẠT ĐỘNG (AUDIT LOG)
-- ============================================================
CREATE TABLE IF NOT EXISTS nhat_ky (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id   INT UNSIGNED NULL,
    hanh_dong       VARCHAR(100) NOT NULL COMMENT 'VD: create | update | delete | login | logout',
    bang_lien_quan  VARCHAR(100) NULL,
    ban_ghi_id      INT UNSIGNED NULL,
    du_lieu_cu      JSON         NULL,
    du_lieu_moi     JSON         NULL,
    ip_address      VARCHAR(45)  NULL,
    user_agent      VARCHAR(255) NULL,
    mo_ta           TEXT         NULL,
    created_at      TIMESTAMP    NULL,
    CONSTRAINT fk_nhatky_user FOREIGN KEY (nguoi_dung_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_nhatky_user    (nguoi_dung_id),
    INDEX idx_nhatky_bang    (bang_lien_quan, ban_ghi_id),
    INDEX idx_nhatky_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 12. BẢNG THÔNG BÁO (NOTIFICATIONS)
-- ============================================================
CREATE TABLE IF NOT EXISTS thong_bao (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nguoi_gui_id INT UNSIGNED NOT NULL,
    tieu_de     VARCHAR(255) NOT NULL,
    noi_dung    TEXT         NOT NULL,
    doi_tuong   ENUM('tat_ca','theo_lop','theo_khoa','ca_nhan') NOT NULL DEFAULT 'tat_ca',
    lop_id      INT UNSIGNED NULL,
    khoa_id     INT UNSIGNED NULL,
    nguoi_nhan_id INT UNSIGNED NULL,
    da_doc      TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    NULL,
    CONSTRAINT fk_tb_nguoigui  FOREIGN KEY (nguoi_gui_id)   REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_tb_lop       FOREIGN KEY (lop_id)         REFERENCES lop(id)   ON DELETE SET NULL,
    CONSTRAINT fk_tb_khoa      FOREIGN KEY (khoa_id)        REFERENCES khoa(id)  ON DELETE SET NULL,
    CONSTRAINT fk_tb_nguoinhan FOREIGN KEY (nguoi_nhan_id)  REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_tb_nguoinhan (nguoi_nhan_id),
    INDEX idx_tb_lop       (lop_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- DỮ LIỆU MẪU (SEED DATA)
-- ============================================================

-- Vai trò
INSERT INTO roles (name, display_name, mo_ta, created_at, updated_at) VALUES
('admin',       'Quản trị hệ thống',       'Toàn quyền hệ thống',                       NOW(), NOW()),
('phong_ctsv',  'Phòng Công tác Sinh viên', 'Duyệt điểm, quản lý danh sách, báo cáo',   NOW(), NOW()),
('giao_vien',   'Giáo viên',                'Xác nhận điểm, xem báo cáo lớp',            NOW(), NOW()),
('ban_can_su',  'Ban cán sự',               'Nhập điểm sơ bộ cho lớp',                   NOW(), NOW()),
('sinh_vien',   'Sinh viên',                'Xem điểm, nộp minh chứng, khiếu nại',       NOW(), NOW());

-- Quyền hạn theo nhóm
INSERT INTO permissions (name, display_name, nhom, created_at, updated_at) VALUES
-- Nhóm: Quản lý người dùng
('user.view',        'Xem danh sách người dùng',      'user',      NOW(), NOW()),
('user.create',      'Tạo tài khoản mới',              'user',      NOW(), NOW()),
('user.edit',        'Chỉnh sửa thông tin người dùng', 'user',      NOW(), NOW()),
('user.delete',      'Xóa tài khoản',                  'user',      NOW(), NOW()),
('user.toggle',      'Kích hoạt / khóa tài khoản',     'user',      NOW(), NOW()),
-- Nhóm: Phân quyền
('role.view',        'Xem danh sách vai trò',          'phan_quyen', NOW(), NOW()),
('role.assign',      'Gán vai trò cho người dùng',     'phan_quyen', NOW(), NOW()),
('permission.manage','Quản lý quyền hạn',              'phan_quyen', NOW(), NOW()),
-- Nhóm: Quản lý lớp / khoa
('lop.view',         'Xem danh sách lớp',              'to_chuc',   NOW(), NOW()),
('lop.create',       'Tạo lớp mới',                    'to_chuc',   NOW(), NOW()),
('lop.edit',         'Chỉnh sửa lớp',                  'to_chuc',   NOW(), NOW()),
('lop.delete',       'Xóa lớp',                        'to_chuc',   NOW(), NOW()),
('khoa.manage',      'Quản lý khoa',                   'to_chuc',   NOW(), NOW()),
-- Nhóm: Học kỳ & tiêu chí
('hocky.manage',     'Quản lý năm học / học kỳ',       'cau_hinh',  NOW(), NOW()),
('tieuchi.manage',   'Quản lý tiêu chí chấm điểm',     'cau_hinh',  NOW(), NOW()),
-- Nhóm: Điểm rèn luyện
('diem.view_all',    'Xem điểm toàn trường',           'diem',      NOW(), NOW()),
('diem.duyet',       'Duyệt điểm chính thức',          'diem',      NOW(), NOW()),
('diem.chinh_sua',   'Chỉnh sửa điểm sau duyệt',       'diem',      NOW(), NOW()),
('diem.xuat',        'Xuất báo cáo điểm',              'diem',      NOW(), NOW()),
-- Nhóm: Hệ thống
('settings.view',    'Xem cấu hình hệ thống',          'he_thong',  NOW(), NOW()),
('settings.edit',    'Chỉnh sửa cấu hình hệ thống',    'he_thong',  NOW(), NOW()),
('backup.manage',    'Backup & restore dữ liệu',        'he_thong',  NOW(), NOW()),
('nhatky.view',      'Xem nhật ký hoạt động',           'he_thong',  NOW(), NOW()),
('thongbao.send',    'Gửi thông báo toàn hệ thống',    'he_thong',  NOW(), NOW());

-- Gán toàn bộ quyền cho Admin (role_id = 1)
INSERT INTO role_has_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Gán quyền cho Phòng CTSV (role_id = 2)
INSERT INTO role_has_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE name IN (
  'user.view','lop.view','lop.create','lop.edit','khoa.manage',
  'hocky.manage','tieuchi.manage',
  'diem.view_all','diem.duyet','diem.chinh_sua','diem.xuat',
  'thongbao.send','nhatky.view'
);

-- Gán quyền cho Giáo viên (role_id = 3)
INSERT INTO role_has_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE name IN (
  'user.view','lop.view','diem.view_all','diem.xuat','thongbao.send'
);

-- Khoa mẫu
INSERT INTO khoa (ten_khoa, ma_khoa, created_at, updated_at) VALUES
('Công nghệ thông tin',    'CNTT',  NOW(), NOW()),
('Kinh tế',                'KT',    NOW(), NOW()),
('Kỹ thuật điện tử',       'KTDT',  NOW(), NOW());

-- Lớp mẫu
INSERT INTO lop (ma_lop, ten_lop, khoa_id, nien_khoa, created_at, updated_at) VALUES
('CNTT01', 'Công nghệ thông tin 01', 1, '2022-2026', NOW(), NOW()),
('CNTT02', 'Công nghệ thông tin 02', 1, '2022-2026', NOW(), NOW()),
('KT01',   'Kinh tế 01',             2, '2022-2026', NOW(), NOW());

-- Tài khoản Admin mặc định (password: Admin@123456)
INSERT INTO users (ho_ten, email, password, role_id, kich_hoat, created_at, updated_at) VALUES
('Quản trị viên', 'admin@qlrl.edu.vn',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 1, 1, NOW(), NOW());

-- Cấu hình hệ thống mặc định
INSERT INTO settings (`key`, `value`, nhom, mo_ta, created_at, updated_at) VALUES
('ten_truong',       'Trường Đại học ABC',          'general', 'Tên trường hiển thị trên hệ thống', NOW(), NOW()),
('diem_toi_da',      '100',                         'diem',    'Điểm rèn luyện tối đa mỗi học kỳ', NOW(), NOW()),
('diem_xuat_sac',    '90',                          'diem',    'Ngưỡng điểm xuất sắc',              NOW(), NOW()),
('diem_tot',         '80',                          'diem',    'Ngưỡng điểm tốt',                   NOW(), NOW()),
('diem_kha',         '65',                          'diem',    'Ngưỡng điểm khá',                   NOW(), NOW()),
('diem_trung_binh',  '50',                          'diem',    'Ngưỡng điểm trung bình',            NOW(), NOW()),
('cho_phep_dk_muon', '0',                           'general', 'Cho phép nộp điểm sau hạn',         NOW(), NOW()),
('email_admin',      'admin@qlrl.edu.vn',           'general', 'Email liên hệ admin',               NOW(), NOW()),
('logo_url',         '/images/logo.png',            'general', 'Đường dẫn logo trường',             NOW(), NOW());

-- ============================================================
-- VIEWS TIỆN ÍCH CHO ADMIN
-- ============================================================

-- View danh sách người dùng kèm vai trò
CREATE OR REPLACE VIEW v_users_full AS
SELECT
    u.id,
    u.ho_ten,
    u.email,
    u.so_dien_thoai,
    r.display_name  AS vai_tro,
    r.name          AS role_name,
    l.ten_lop,
    k.ten_khoa,
    u.kich_hoat,
    u.last_login_at,
    u.created_at
FROM users u
JOIN roles r ON r.id = u.role_id
LEFT JOIN lop   l ON l.id = u.lop_id
LEFT JOIN khoa  k ON k.id = u.khoa_id;

-- View thống kê người dùng theo vai trò
CREATE OR REPLACE VIEW v_thongke_users AS
SELECT
    r.display_name AS vai_tro,
    COUNT(u.id)    AS tong_so,
    SUM(u.kich_hoat = 1) AS dang_hoat_dong,
    SUM(u.kich_hoat = 0) AS da_khoa
FROM roles r
LEFT JOIN users u ON u.role_id = r.id
GROUP BY r.id, r.display_name;

-- View nhật ký kèm tên người dùng
CREATE OR REPLACE VIEW v_nhat_ky_full AS
SELECT
    n.id,
    u.ho_ten        AS nguoi_thuc_hien,
    u.email,
    n.hanh_dong,
    n.bang_lien_quan,
    n.ban_ghi_id,
    n.mo_ta,
    n.ip_address,
    n.created_at
FROM nhat_ky n
LEFT JOIN users u ON u.id = n.nguoi_dung_id
ORDER BY n.created_at DESC;

-- ============================================================
-- KẾT THÚC SCRIPT
-- ============================================================
