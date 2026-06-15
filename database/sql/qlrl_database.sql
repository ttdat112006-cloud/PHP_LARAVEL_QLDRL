-- ============================================================
-- CSDL HỆ THỐNG QUẢN LÝ ĐIỂM RÈN LUYỆN SINH VIÊN
-- Phiên bản: 1.0
-- Mô tả: Schema đầy đủ theo sidebar admin
-- ============================================================

CREATE DATABASE IF NOT EXISTS qlrl_sinhvien
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE qlrl_sinhvien;

-- ============================================================
-- MODULE 1: QUẢN LÝ NGƯỜI DÙNG
-- ============================================================

-- Bảng: Khoa (dùng trước vì được tham chiếu bởi nhiều bảng)
CREATE TABLE khoa (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ma_khoa     VARCHAR(20)  NOT NULL UNIQUE,
    ten_khoa    VARCHAR(150) NOT NULL,
    mo_ta       TEXT,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,  -- 1: active, 0: inactive
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) COMMENT 'Danh sách khoa/ngành';

-- Bảng: Khóa học (năm học vào)
CREATE TABLE khoa_hoc (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ma_kh       VARCHAR(20)  NOT NULL UNIQUE,
    ten_kh      VARCHAR(100) NOT NULL,   -- VD: Khóa 2021-2025
    nam_bat_dau YEAR         NOT NULL,
    nam_ket_thuc YEAR,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) COMMENT 'Khóa học (niên khóa)';

-- Bảng: Lớp học
CREATE TABLE lop (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ma_lop      VARCHAR(20)  NOT NULL UNIQUE,
    ten_lop     VARCHAR(100) NOT NULL,
    khoa_id     INT          NOT NULL,
    khoa_hoc_id INT          NOT NULL,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (khoa_id)     REFERENCES khoa(id),
    FOREIGN KEY (khoa_hoc_id) REFERENCES khoa_hoc(id)
) COMMENT 'Lớp sinh viên';

-- Bảng: Vai trò hệ thống
CREATE TABLE roles (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ma_role     VARCHAR(50)  NOT NULL UNIQUE,  -- ADMIN, CTSV, CV, SV
    ten_role    VARCHAR(100) NOT NULL,
    mo_ta       TEXT,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) COMMENT 'Vai trò người dùng';

-- Bảng: Quyền hạn
CREATE TABLE permissions (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_permission   VARCHAR(100) NOT NULL UNIQUE,  -- VD: SV.VIEW, DOT.CREATE
    ten_permission  VARCHAR(150) NOT NULL,
    module          VARCHAR(50),                   -- VD: SV, DOT, TC, ...
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) COMMENT 'Danh sách quyền hạn';

-- Bảng: Phân quyền (role - permission)
CREATE TABLE role_permissions (
    role_id       INT NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id)       REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) COMMENT 'Phân quyền cho vai trò';

-- Bảng: Tài khoản người dùng
CREATE TABLE users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(100) NOT NULL UNIQUE,
    email        VARCHAR(150) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    ho_ten       VARCHAR(150) NOT NULL,
    avatar       VARCHAR(300),
    role_id      INT          NOT NULL,
    trang_thai   TINYINT(1)   NOT NULL DEFAULT 1,  -- 1: active, 0: locked
    last_login   DATETIME,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) COMMENT 'Tài khoản người dùng hệ thống';

-- Bảng: Sinh viên
CREATE TABLE sinh_vien (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL UNIQUE,
    ma_sv        VARCHAR(20)  NOT NULL UNIQUE,
    ho_ten       VARCHAR(150) NOT NULL,
    gioi_tinh    ENUM('Nam','Nữ','Khác') NOT NULL DEFAULT 'Nam',
    ngay_sinh    DATE,
    so_dien_thoai VARCHAR(15),
    dia_chi      TEXT,
    lop_id       INT          NOT NULL,
    khoa_id      INT          NOT NULL,
    khoa_hoc_id  INT          NOT NULL,
    anh_dai_dien VARCHAR(300),
    trang_thai   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id),
    FOREIGN KEY (lop_id)      REFERENCES lop(id),
    FOREIGN KEY (khoa_id)     REFERENCES khoa(id),
    FOREIGN KEY (khoa_hoc_id) REFERENCES khoa_hoc(id)
) COMMENT 'Thông tin sinh viên';

-- Bảng: Cố vấn học tập
CREATE TABLE co_van_hoc_tap (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT          NOT NULL UNIQUE,
    ma_cv         VARCHAR(20)  NOT NULL UNIQUE,
    ho_ten        VARCHAR(150) NOT NULL,
    chuc_danh     VARCHAR(100),
    khoa_id       INT          NOT NULL,
    so_dien_thoai VARCHAR(15),
    email_noi_bo  VARCHAR(150),
    trang_thai    TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)  REFERENCES users(id),
    FOREIGN KEY (khoa_id)  REFERENCES khoa(id)
) COMMENT 'Thông tin cố vấn học tập';

-- Bảng: Cán bộ CTSV
CREATE TABLE can_bo_ctsv (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT          NOT NULL UNIQUE,
    ma_cb         VARCHAR(20)  NOT NULL UNIQUE,
    ho_ten        VARCHAR(150) NOT NULL,
    chuc_vu       VARCHAR(100),
    so_dien_thoai VARCHAR(15),
    email_noi_bo  VARCHAR(150),
    trang_thai    TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) COMMENT 'Cán bộ công tác sinh viên';

-- Bảng: Gán cố vấn học tập cho lớp
CREATE TABLE phan_cong_co_van (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    co_van_id  INT NOT NULL,
    lop_id     INT NOT NULL,
    hoc_ky     VARCHAR(20) NOT NULL,  -- VD: HK1_2024
    trang_thai TINYINT(1)  NOT NULL DEFAULT 1,
    created_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cv_lop_hk (co_van_id, lop_id, hoc_ky),
    FOREIGN KEY (co_van_id) REFERENCES co_van_hoc_tap(id),
    FOREIGN KEY (lop_id)    REFERENCES lop(id)
) COMMENT 'Phân công cố vấn học tập theo lớp';

-- ============================================================
-- MODULE 3: QUẢN LÝ CÂU LẠC BỘ
-- ============================================================

-- Bảng: Câu lạc bộ
CREATE TABLE cau_lac_bo (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ma_clb      VARCHAR(20)  NOT NULL UNIQUE,
    ten_clb     VARCHAR(200) NOT NULL,
    mo_ta       TEXT,
    logo        VARCHAR(300),
    ngay_thanh_lap DATE,
    khoa_id     INT,                   -- CLB trực thuộc khoa (NULL = toàn trường)
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (khoa_id) REFERENCES khoa(id)
) COMMENT 'Danh sách câu lạc bộ';

-- Bảng: Thành viên CLB
CREATE TABLE thanh_vien_clb (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    clb_id      INT          NOT NULL,
    sv_id       INT          NOT NULL,
    vai_tro     ENUM('Thành viên','Ban chấp hành','Phó chủ nhiệm','Chủ nhiệm') NOT NULL DEFAULT 'Thành viên',
    ngay_tham_gia DATE       NOT NULL,
    ngay_roi    DATE,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,  -- 1: đang sinh hoạt
    ghi_chu     TEXT,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sv_clb (clb_id, sv_id),
    FOREIGN KEY (clb_id) REFERENCES cau_lac_bo(id),
    FOREIGN KEY (sv_id)  REFERENCES sinh_vien(id)
) COMMENT 'Thành viên câu lạc bộ';

-- Bảng: Chỉ định chủ nhiệm CLB
CREATE TABLE chi_dinh_chu_nhiem (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    clb_id     INT          NOT NULL,
    sv_id      INT          NOT NULL,
    tu_ngay    DATE         NOT NULL,
    den_ngay   DATE,
    quyet_dinh VARCHAR(100),
    ghi_chu    TEXT,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (clb_id) REFERENCES cau_lac_bo(id),
    FOREIGN KEY (sv_id)  REFERENCES sinh_vien(id)
) COMMENT 'Lịch sử chỉ định chủ nhiệm CLB';

-- Bảng: Sự kiện
CREATE TABLE su_kien (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_sk           VARCHAR(30)  NOT NULL UNIQUE,
    ten_sk          VARCHAR(200) NOT NULL,
    mo_ta           TEXT,
    ngay_to_chuc    DATETIME     NOT NULL,
    dia_diem        VARCHAR(300),
    so_luong_tham_gia INT,
    clb_id          INT,           -- NULL = sự kiện trường/khoa
    khoa_id         INT,
    trang_thai      ENUM('Sắp diễn ra','Đang diễn ra','Đã kết thúc','Hủy') NOT NULL DEFAULT 'Sắp diễn ra',
    created_by      INT          NOT NULL,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (clb_id)     REFERENCES cau_lac_bo(id),
    FOREIGN KEY (khoa_id)    REFERENCES khoa(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
) COMMENT 'Sự kiện của CLB / trường / khoa';

-- Bảng: Đăng ký tham gia sự kiện
CREATE TABLE tham_gia_su_kien (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    sk_id      INT          NOT NULL,
    sv_id      INT          NOT NULL,
    ngay_dang_ky DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    xac_nhan   TINYINT(1)   NOT NULL DEFAULT 0,  -- 1: đã xác nhận tham gia
    ghi_chu    TEXT,
    UNIQUE KEY uq_sv_sk (sk_id, sv_id),
    FOREIGN KEY (sk_id) REFERENCES su_kien(id),
    FOREIGN KEY (sv_id) REFERENCES sinh_vien(id)
) COMMENT 'Đăng ký tham gia sự kiện';

-- ============================================================
-- MODULE 4: TIÊU CHÍ ĐIỂM RÈN LUYỆN
-- ============================================================

-- Bảng: Bộ tiêu chí (nhóm)
CREATE TABLE bo_tieu_chi (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ma_btc      VARCHAR(20)  NOT NULL UNIQUE,
    ten_btc     VARCHAR(200) NOT NULL,
    mo_ta       TEXT,
    thu_tu      INT          NOT NULL DEFAULT 0,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) COMMENT 'Bộ/nhóm tiêu chí đánh giá';

-- Bảng: Tiêu chí chi tiết
CREATE TABLE tieu_chi (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    bo_tc_id    INT          NOT NULL,
    ma_tc       VARCHAR(30)  NOT NULL UNIQUE,
    ten_tc      VARCHAR(300) NOT NULL,
    mo_ta       TEXT,
    loai        ENUM('Tu đánh giá','Minh chứng') NOT NULL DEFAULT 'Tu đánh giá',
    thu_tu      INT          NOT NULL DEFAULT 0,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bo_tc_id) REFERENCES bo_tieu_chi(id)
) COMMENT 'Tiêu chí đánh giá chi tiết';

-- Bảng: Điểm tối đa theo tiêu chí (có thể thay đổi theo đợt)
CREATE TABLE diem_toi_da (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    tc_id       INT          NOT NULL,
    diem_max    DECIMAL(5,2) NOT NULL DEFAULT 0,
    hoc_ky      VARCHAR(20)  NOT NULL,   -- VD: HK1_2024
    ap_dung_tu  DATE,
    ghi_chu     TEXT,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tc_id) REFERENCES tieu_chi(id)
) COMMENT 'Điểm tối đa cho từng tiêu chí theo học kỳ';

-- Bảng: Quy tắc tính điểm
CREATE TABLE quy_tac_tinh_diem (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ten_qt      VARCHAR(200) NOT NULL,
    mo_ta       TEXT,
    cong_thuc   TEXT,                  -- Mô tả công thức tính
    tong_diem_max DECIMAL(5,2) NOT NULL DEFAULT 100,
    xep_loai_xuat_sac  DECIMAL(5,2) NOT NULL DEFAULT 90,
    xep_loai_tot       DECIMAL(5,2) NOT NULL DEFAULT 80,
    xep_loai_kha       DECIMAL(5,2) NOT NULL DEFAULT 65,
    xep_loai_trung_binh DECIMAL(5,2) NOT NULL DEFAULT 50,
    -- < xep_loai_trung_binh => Yếu / Kém
    ap_dung_tu  DATE,
    trang_thai  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) COMMENT 'Quy tắc và thang điểm xếp loại';

-- ============================================================
-- MODULE 5: QUẢN LÝ ĐỢT ĐÁNH GIÁ
-- ============================================================

-- Bảng: Đợt đánh giá
CREATE TABLE dot_danh_gia (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ma_dot          VARCHAR(30)  NOT NULL UNIQUE,
    ten_dot         VARCHAR(200) NOT NULL,
    hoc_ky          VARCHAR(20)  NOT NULL,    -- HK1_2024, HK2_2024
    nam_hoc         VARCHAR(10)  NOT NULL,    -- 2024-2025
    quy_tac_id      INT          NOT NULL,
    ngay_bat_dau    DATE         NOT NULL,
    ngay_ket_thuc   DATE         NOT NULL,
    trang_thai      ENUM('Chưa mở','Đang mở','Đã đóng','Đã khóa') NOT NULL DEFAULT 'Chưa mở',
    mo_ta           TEXT,
    created_by      INT          NOT NULL,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (quy_tac_id) REFERENCES quy_tac_tinh_diem(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
) COMMENT 'Đợt đánh giá điểm rèn luyện';

-- Bảng: Mở/Đóng đợt đánh giá theo lớp/khoa
CREATE TABLE mo_dong_dot (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    dot_id      INT          NOT NULL,
    doi_tuong   ENUM('Tất cả','Khoa','Lớp') NOT NULL DEFAULT 'Tất cả',
    khoa_id     INT,
    lop_id      INT,
    trang_thai  ENUM('Mở','Đóng') NOT NULL DEFAULT 'Mở',
    thoi_diem   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    thuc_hien_boi INT        NOT NULL,
    ghi_chu     TEXT,
    FOREIGN KEY (dot_id)         REFERENCES dot_danh_gia(id),
    FOREIGN KEY (khoa_id)        REFERENCES khoa(id),
    FOREIGN KEY (lop_id)         REFERENCES lop(id),
    FOREIGN KEY (thuc_hien_boi)  REFERENCES users(id)
) COMMENT 'Lịch sử mở/đóng đợt đánh giá';

-- Bảng: Gia hạn thời gian nộp
CREATE TABLE gia_han_thoi_gian (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    dot_id       INT          NOT NULL,
    doi_tuong    ENUM('Khoa','Lớp','Sinh viên') NOT NULL,
    khoa_id      INT,
    lop_id       INT,
    sv_id        INT,
    ngay_gia_han DATE         NOT NULL,
    ly_do        TEXT,
    created_by   INT          NOT NULL,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dot_id)     REFERENCES dot_danh_gia(id),
    FOREIGN KEY (khoa_id)    REFERENCES khoa(id),
    FOREIGN KEY (lop_id)     REFERENCES lop(id),
    FOREIGN KEY (sv_id)      REFERENCES sinh_vien(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
) COMMENT 'Gia hạn thời gian nộp đánh giá';

-- ============================================================
-- MODULE 6: ĐÁNH GIÁ & DUYỆT KẾT QUẢ
-- ============================================================

-- Bảng: Phiếu đánh giá rèn luyện của sinh viên
CREATE TABLE phieu_danh_gia (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    dot_id          INT          NOT NULL,
    sv_id           INT          NOT NULL,
    tong_diem_sv    DECIMAL(5,2),    -- Sinh viên tự chấm
    tong_diem_cv    DECIMAL(5,2),    -- Cố vấn chấm
    tong_diem_cuoi  DECIMAL(5,2),    -- Điểm sau duyệt cuối
    xep_loai        ENUM('Xuất sắc','Tốt','Khá','Trung bình','Yếu','Kém'),
    trang_thai      ENUM('Chưa nộp','Đã nộp','Cố vấn đã duyệt','CTSV đã duyệt','Đã khóa') NOT NULL DEFAULT 'Chưa nộp',
    ngay_nop        DATETIME,
    ngay_cv_duyet   DATETIME,
    ngay_ctsv_duyet DATETIME,
    ghi_chu_sv      TEXT,
    ghi_chu_cv      TEXT,
    ghi_chu_ctsv    TEXT,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_dot_sv (dot_id, sv_id),
    FOREIGN KEY (dot_id) REFERENCES dot_danh_gia(id),
    FOREIGN KEY (sv_id)  REFERENCES sinh_vien(id)
) COMMENT 'Phiếu đánh giá rèn luyện của sinh viên';

-- Bảng: Chi tiết điểm từng tiêu chí
CREATE TABLE chi_tiet_danh_gia (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    phieu_id        INT          NOT NULL,
    tc_id           INT          NOT NULL,
    diem_sv         DECIMAL(5,2),   -- SV tự chấm
    diem_cv         DECIMAL(5,2),   -- CV chấm
    diem_cuoi       DECIMAL(5,2),   -- Điểm chốt
    ghi_chu         TEXT,
    UNIQUE KEY uq_phieu_tc (phieu_id, tc_id),
    FOREIGN KEY (phieu_id) REFERENCES phieu_danh_gia(id) ON DELETE CASCADE,
    FOREIGN KEY (tc_id)    REFERENCES tieu_chi(id)
) COMMENT 'Điểm chi tiết từng tiêu chí trong phiếu';

-- Bảng: Quản lý minh chứng
CREATE TABLE minh_chung (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    phieu_id     INT          NOT NULL,
    tc_id        INT          NOT NULL,
    ten_file     VARCHAR(300) NOT NULL,
    duong_dan    VARCHAR(500) NOT NULL,
    loai_file    VARCHAR(50),     -- image/pdf/doc...
    kich_thuoc   INT,             -- bytes
    mo_ta        TEXT,
    trang_thai   ENUM('Chờ duyệt','Hợp lệ','Không hợp lệ') NOT NULL DEFAULT 'Chờ duyệt',
    duyet_boi    INT,
    ngay_duyet   DATETIME,
    ghi_chu_duyet TEXT,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (phieu_id)  REFERENCES phieu_danh_gia(id) ON DELETE CASCADE,
    FOREIGN KEY (tc_id)     REFERENCES tieu_chi(id),
    FOREIGN KEY (duyet_boi) REFERENCES users(id)
) COMMENT 'Minh chứng đính kèm cho tiêu chí';

-- Bảng: Quản lý khiếu nại
CREATE TABLE khieu_nai (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    phieu_id        INT          NOT NULL,
    sv_id           INT          NOT NULL,
    noi_dung        TEXT         NOT NULL,
    tc_id           INT,             -- Khiếu nại tiêu chí cụ thể (NULL = tổng thể)
    diem_de_nghi    DECIMAL(5,2),
    trang_thai      ENUM('Chờ xử lý','Đang xử lý','Đã giải quyết','Từ chối') NOT NULL DEFAULT 'Chờ xử lý',
    ket_qua_xu_ly   TEXT,
    xu_ly_boi       INT,
    ngay_xu_ly      DATETIME,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (phieu_id)    REFERENCES phieu_danh_gia(id),
    FOREIGN KEY (sv_id)       REFERENCES sinh_vien(id),
    FOREIGN KEY (tc_id)       REFERENCES tieu_chi(id),
    FOREIGN KEY (xu_ly_boi)   REFERENCES users(id)
) COMMENT 'Khiếu nại kết quả đánh giá';

-- Bảng: Khóa kết quả (lưu lịch sử khóa)
CREATE TABLE khoa_ket_qua (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    dot_id      INT          NOT NULL,
    doi_tuong   ENUM('Tất cả','Khoa','Lớp') NOT NULL DEFAULT 'Tất cả',
    khoa_id     INT,
    lop_id      INT,
    khoa_boi    INT          NOT NULL,
    thoi_diem   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ghi_chu     TEXT,
    FOREIGN KEY (dot_id)   REFERENCES dot_danh_gia(id),
    FOREIGN KEY (khoa_id)  REFERENCES khoa(id),
    FOREIGN KEY (lop_id)   REFERENCES lop(id),
    FOREIGN KEY (khoa_boi) REFERENCES users(id)
) COMMENT 'Lịch sử khóa kết quả đợt đánh giá';

-- ============================================================
-- MODULE 8: MODULE BỔ SUNG THỰC TẾ
-- ============================================================

-- Bảng: Thông báo
CREATE TABLE thong_bao (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    tieu_de      VARCHAR(300) NOT NULL,
    noi_dung     TEXT         NOT NULL,
    loai         ENUM('Hệ thống','Đợt đánh giá','CLB','Sự kiện','Khác') NOT NULL DEFAULT 'Hệ thống',
    doi_tuong    ENUM('Tất cả','Khoa','Lớp','Sinh viên','CTSV','Cố vấn') NOT NULL DEFAULT 'Tất cả',
    khoa_id      INT,
    lop_id       INT,
    da_doc       TINYINT(1)   NOT NULL DEFAULT 0,
    gui_boi      INT          NOT NULL,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (khoa_id) REFERENCES khoa(id),
    FOREIGN KEY (lop_id)  REFERENCES lop(id),
    FOREIGN KEY (gui_boi) REFERENCES users(id)
) COMMENT 'Thông báo hệ thống';

-- Bảng: Trạng thái đọc thông báo
CREATE TABLE thong_bao_da_doc (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    tb_id       INT       NOT NULL,
    user_id     INT       NOT NULL,
    doc_luc     DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_tb_user (tb_id, user_id),
    FOREIGN KEY (tb_id)   REFERENCES thong_bao(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
) COMMENT 'Trạng thái đọc thông báo của người dùng';

-- Bảng: Nhật ký hệ thống
CREATE TABLE nhat_ky_he_thong (
    id          BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT,
    hanh_dong   VARCHAR(100) NOT NULL,    -- CREATE, UPDATE, DELETE, LOGIN...
    doi_tuong   VARCHAR(100),             -- Tên bảng/module
    doi_tuong_id INT,
    mo_ta       TEXT,
    ip_address  VARCHAR(45),
    user_agent  VARCHAR(500),
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) COMMENT 'Nhật ký thao tác hệ thống';

-- ============================================================
-- DỮ LIỆU MẪU BAN ĐẦU (Seed Data)
-- ============================================================

-- Vai trò mặc định
INSERT INTO roles (ma_role, ten_role, mo_ta) VALUES
('ADMIN',  'Quản trị hệ thống',    'Toàn quyền hệ thống'),
('CTSV',   'Cán bộ CTSV',          'Quản lý đợt đánh giá, duyệt điểm cuối'),
('CV',     'Cố vấn học tập',        'Duyệt điểm cho lớp phụ trách'),
('SV',     'Sinh viên',             'Tự đánh giá và nộp minh chứng');

-- Quyền mẫu
INSERT INTO permissions (ma_permission, ten_permission, module) VALUES
('SV.VIEW',       'Xem danh sách sinh viên',       'SV'),
('SV.CREATE',     'Thêm sinh viên',                 'SV'),
('SV.EDIT',       'Sửa thông tin sinh viên',        'SV'),
('SV.DELETE',     'Xóa sinh viên',                  'SV'),
('DOT.VIEW',      'Xem đợt đánh giá',               'DOT'),
('DOT.CREATE',    'Tạo đợt đánh giá',               'DOT'),
('DOT.OPEN_CLOSE','Mở/Đóng đợt đánh giá',          'DOT'),
('PHIEU.SUBMIT',  'Nộp phiếu đánh giá',             'PHIEU'),
('PHIEU.CV_DUYET','Cố vấn duyệt phiếu',             'PHIEU'),
('PHIEU.CTSV_DUYET','CTSV duyệt điểm cuối',         'PHIEU'),
('PHIEU.LOCK',    'Khóa kết quả',                   'PHIEU'),
('TC.MANAGE',     'Quản lý tiêu chí',               'TC'),
('REPORT.VIEW',   'Xem báo cáo thống kê',           'REPORT'),
('REPORT.EXPORT', 'Xuất Excel/PDF',                 'REPORT'),
('CLB.MANAGE',    'Quản lý câu lạc bộ',             'CLB'),
('LOG.VIEW',      'Xem nhật ký hệ thống',           'LOG');

-- Admin mặc định (password: Admin@123 - cần hash khi dùng thực tế)
INSERT INTO users (username, email, password, ho_ten, role_id) VALUES
('admin', 'admin@school.edu.vn', '$2b$10$PLACEHOLDER_HASH', 'Quản trị viên', 1);

-- Quy tắc tính điểm mặc định
INSERT INTO quy_tac_tinh_diem (ten_qt, mo_ta, tong_diem_max, xep_loai_xuat_sac, xep_loai_tot, xep_loai_kha, xep_loai_trung_binh, trang_thai) VALUES
('Quy tắc chuẩn 100 điểm', 'Thang điểm 100 theo quy định Bộ GD&ĐT', 100, 90, 80, 65, 50, 1);

-- ============================================================
-- INDEXES BỔ SUNG ĐỂ TỐI ƯU TRUY VẤN
-- ============================================================

CREATE INDEX idx_sv_lop       ON sinh_vien(lop_id);
CREATE INDEX idx_sv_khoa      ON sinh_vien(khoa_id);
CREATE INDEX idx_phieu_dot    ON phieu_danh_gia(dot_id);
CREATE INDEX idx_phieu_sv     ON phieu_danh_gia(sv_id);
CREATE INDEX idx_phieu_status ON phieu_danh_gia(trang_thai);
CREATE INDEX idx_log_user     ON nhat_ky_he_thong(user_id);
CREATE INDEX idx_log_time     ON nhat_ky_he_thong(created_at);
CREATE INDEX idx_mc_phieu     ON minh_chung(phieu_id);
CREATE INDEX idx_kn_sv        ON khieu_nai(sv_id);
CREATE INDEX idx_dot_hocky    ON dot_danh_gia(hoc_ky);
