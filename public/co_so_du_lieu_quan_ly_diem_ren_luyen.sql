-- =========================================================
-- CO SO DU LIEU: quan_ly_diem_ren_luyen
-- Quy tac dat ten: tieng_viet_khong_dau, snake_case
-- He quan tri de xuat: MySQL 8+
-- =========================================================

CREATE DATABASE IF NOT EXISTS quan_ly_diem_ren_luyen
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE quan_ly_diem_ren_luyen;

-- =========================================================
-- 1. NHOM TAI KHOAN, VAI TRO, PHAN QUYEN
-- =========================================================

CREATE TABLE nguoi_dung (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    mat_khau_hash VARCHAR(255) NOT NULL,
    da_xac_thuc_email BOOLEAN NOT NULL DEFAULT FALSE,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    lan_dang_nhap_cuoi DATETIME NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE vai_tro (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ma_vai_tro VARCHAR(100) NOT NULL UNIQUE,
    ten_vai_tro VARCHAR(255) NOT NULL,
    mo_ta TEXT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE quyen (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ma_quyen VARCHAR(100) NOT NULL UNIQUE,
    ten_quyen VARCHAR(255) NOT NULL,
    mo_ta TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE vai_tro_quyen (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    vai_tro_id BIGINT NOT NULL,
    quyen_id BIGINT NOT NULL,
    UNIQUE (vai_tro_id, quyen_id),
    FOREIGN KEY (vai_tro_id) REFERENCES vai_tro(id),
    FOREIGN KEY (quyen_id) REFERENCES quyen(id)
) ENGINE=InnoDB;

CREATE TABLE nguoi_dung_vai_tro (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nguoi_dung_id BIGINT NOT NULL,
    vai_tro_id BIGINT NOT NULL,

    -- pham_vi giup phan quyen theo toan_truong, khoa, nganh, lop, clb, phong_ban...
    loai_pham_vi VARCHAR(50) NOT NULL DEFAULT 'toan_truong',
    pham_vi_id BIGINT NULL,

    ngay_bat_dau DATE NULL,
    ngay_ket_thuc DATE NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',

    UNIQUE (nguoi_dung_id, vai_tro_id, loai_pham_vi, pham_vi_id),
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
    FOREIGN KEY (vai_tro_id) REFERENCES vai_tro(id)
) ENGINE=InnoDB;

-- =========================================================
-- 2. NHOM DON VI, KHOA, NGANH, HE DAO TAO, LOP, SINH VIEN
-- =========================================================

CREATE TABLE don_vi (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ma_don_vi VARCHAR(100) NOT NULL UNIQUE,
    ten_don_vi VARCHAR(255) NOT NULL,
    loai_don_vi VARCHAR(50) NOT NULL,
    don_vi_cha_id BIGINT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    FOREIGN KEY (don_vi_cha_id) REFERENCES don_vi(id)
) ENGINE=InnoDB;

CREATE TABLE khoa (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ma_khoa VARCHAR(100) NOT NULL UNIQUE,
    ten_khoa VARCHAR(255) NOT NULL,
    don_vi_id BIGINT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    FOREIGN KEY (don_vi_id) REFERENCES don_vi(id)
) ENGINE=InnoDB;

CREATE TABLE nganh (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    khoa_id BIGINT NOT NULL,
    ma_nganh VARCHAR(100) NOT NULL UNIQUE,
    ten_nganh VARCHAR(255) NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    FOREIGN KEY (khoa_id) REFERENCES khoa(id)
) ENGINE=InnoDB;

CREATE TABLE he_dao_tao (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ma_he VARCHAR(100) NOT NULL UNIQUE,
    ten_he VARCHAR(255) NOT NULL,
    mo_ta TEXT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong'
) ENGINE=InnoDB;

CREATE TABLE lop (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nganh_id BIGINT NOT NULL,
    he_dao_tao_id BIGINT NOT NULL,
    ma_lop VARCHAR(100) NOT NULL UNIQUE,
    ten_lop VARCHAR(255) NOT NULL,
    khoa_hoc VARCHAR(50) NULL,
    nam_nhap_hoc YEAR NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    FOREIGN KEY (nganh_id) REFERENCES nganh(id),
    FOREIGN KEY (he_dao_tao_id) REFERENCES he_dao_tao(id)
) ENGINE=InnoDB;

CREATE TABLE sinh_vien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nguoi_dung_id BIGINT NOT NULL UNIQUE,
    lop_id BIGINT NOT NULL,
    ma_sinh_vien VARCHAR(100) NOT NULL UNIQUE,
    ho_ten VARCHAR(255) NOT NULL,
    ngay_sinh DATE NULL,
    gioi_tinh VARCHAR(20) NULL,
    so_dien_thoai VARCHAR(30) NULL,
    dia_chi TEXT NULL,
    trang_thai_hoc_tap VARCHAR(50) NOT NULL DEFAULT 'dang_hoc',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
    FOREIGN KEY (lop_id) REFERENCES lop(id)
) ENGINE=InnoDB;

CREATE TABLE sinh_vien_vai_tro_lop (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    sinh_vien_id BIGINT NOT NULL,
    lop_id BIGINT NOT NULL,
    vai_tro_lop VARCHAR(100) NOT NULL,
    tu_ngay DATE NULL,
    den_ngay DATE NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id),
    FOREIGN KEY (lop_id) REFERENCES lop(id)
) ENGINE=InnoDB;

-- =========================================================
-- 3. NHOM NHAN SU, GIANG VIEN, CO VAN HOC TAP
-- =========================================================

CREATE TABLE nhan_su (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nguoi_dung_id BIGINT NOT NULL UNIQUE,
    don_vi_id BIGINT NULL,
    ma_nhan_su VARCHAR(100) NOT NULL UNIQUE,
    ho_ten VARCHAR(255) NOT NULL,
    so_dien_thoai VARCHAR(30) NULL,
    chuc_vu VARCHAR(255) NULL,
    loai_nhan_su VARCHAR(100) NOT NULL DEFAULT 'nhan_vien',
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
    FOREIGN KEY (don_vi_id) REFERENCES don_vi(id)
) ENGINE=InnoDB;

CREATE TABLE ho_so_giang_vien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nhan_su_id BIGINT NOT NULL UNIQUE,
    hoc_vi VARCHAR(100) NULL,
    bo_mon VARCHAR(255) NULL,
    chuyen_nganh VARCHAR(255) NULL,
    FOREIGN KEY (nhan_su_id) REFERENCES nhan_su(id)
) ENGINE=InnoDB;

CREATE TABLE nam_hoc (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ten_nam_hoc VARCHAR(50) NOT NULL UNIQUE,
    nam_bat_dau YEAR NOT NULL,
    nam_ket_thuc YEAR NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong'
) ENGINE=InnoDB;

CREATE TABLE phan_cong_co_van (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nhan_su_id BIGINT NOT NULL,
    lop_id BIGINT NOT NULL,
    nam_hoc_id BIGINT NOT NULL,
    hoc_ky VARCHAR(50) NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    UNIQUE (nhan_su_id, lop_id, nam_hoc_id, hoc_ky),
    FOREIGN KEY (nhan_su_id) REFERENCES nhan_su(id),
    FOREIGN KEY (lop_id) REFERENCES lop(id),
    FOREIGN KEY (nam_hoc_id) REFERENCES nam_hoc(id)
) ENGINE=InnoDB;

-- =========================================================
-- 4. KY DANH GIA VA BO TIEU CHI DONG
-- =========================================================

CREATE TABLE bo_tieu_chi (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nam_hoc_id BIGINT NULL,
    ten_bo_tieu_chi VARCHAR(255) NOT NULL,
    mo_ta TEXT NULL,
    phien_ban INT NOT NULL DEFAULT 1,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'ban_nhap',
    nguoi_tao_id BIGINT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (nam_hoc_id) REFERENCES nam_hoc(id),
    FOREIGN KEY (nguoi_tao_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE ky_danh_gia (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nam_hoc_id BIGINT NOT NULL,
    bo_tieu_chi_id BIGINT NOT NULL,
    hoc_ky VARCHAR(50) NOT NULL,
    ten_ky_danh_gia VARCHAR(255) NOT NULL,
    ngay_bat_dau DATE NOT NULL,
    ngay_ket_thuc DATE NOT NULL,
    han_sinh_vien_tu_danh_gia DATETIME NULL,
    han_lop_duyet DATETIME NULL,
    han_co_van_duyet DATETIME NULL,
    han_pctsv_duyet DATETIME NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'chua_mo',
    nguoi_tao_id BIGINT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (nam_hoc_id) REFERENCES nam_hoc(id),
    FOREIGN KEY (bo_tieu_chi_id) REFERENCES bo_tieu_chi(id),
    FOREIGN KEY (nguoi_tao_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE tieu_chi (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    bo_tieu_chi_id BIGINT NOT NULL,
    tieu_chi_cha_id BIGINT NULL,
    ma_tieu_chi VARCHAR(100) NOT NULL,
    ten_tieu_chi VARCHAR(500) NOT NULL,
    mo_ta TEXT NULL,

    diem_toi_da DECIMAL(5,2) NULL,
    diem_toi_thieu DECIMAL(5,2) NULL DEFAULT 0,

    -- cong_diem, tru_diem, chon_mot, chon_nhieu, tinh_tu_du_lieu, vuot_khung, nhom
    kieu_tinh_diem VARCHAR(100) NOT NULL DEFAULT 'cong_diem',

    -- hoc_tap, su_kien, tu_khai, he_thong, thu_cong, tong_hop
    nguon_diem VARCHAR(100) NOT NULL DEFAULT 'tu_khai',

    bat_buoc_minh_chung BOOLEAN NOT NULL DEFAULT FALSE,
    cho_phep_sinh_vien_tu_khai BOOLEAN NOT NULL DEFAULT TRUE,
    cho_phep_vuot_diem_toi_da BOOLEAN NOT NULL DEFAULT FALSE,

    thu_tu INT NOT NULL DEFAULT 0,
    cap_do INT NOT NULL DEFAULT 1,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',

    UNIQUE (bo_tieu_chi_id, ma_tieu_chi),
    FOREIGN KEY (bo_tieu_chi_id) REFERENCES bo_tieu_chi(id),
    FOREIGN KEY (tieu_chi_cha_id) REFERENCES tieu_chi(id)
) ENGINE=InnoDB;

CREATE TABLE quy_tac_tinh_diem (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tieu_chi_id BIGINT NOT NULL,
    ten_quy_tac VARCHAR(255) NOT NULL,
    ma_du_lieu VARCHAR(100) NULL,
    toan_tu VARCHAR(50) NULL,
    gia_tri_so_sanh VARCHAR(255) NULL,
    diem_ket_qua DECIMAL(5,2) NOT NULL DEFAULT 0,
    do_uu_tien INT NOT NULL DEFAULT 0,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id)
) ENGINE=InnoDB;

-- =========================================================
-- 5. DU LIEU HOC TAP DE HE THONG TU DONG TONG HOP
-- =========================================================

CREATE TABLE du_lieu_hoc_tap (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    sinh_vien_id BIGINT NOT NULL,
    ky_danh_gia_id BIGINT NOT NULL,

    diem_trung_binh DECIMAL(4,2) NULL,
    xep_loai_hoc_tap VARCHAR(100) NULL,
    diem_trung_binh_hoc_ky_truoc DECIMAL(4,2) NULL,

    so_buoi_vang INT NOT NULL DEFAULT 0,
    co_vi_pham_quy_che_thi BOOLEAN NOT NULL DEFAULT FALSE,
    co_vi_pham_phap_luat BOOLEAN NOT NULL DEFAULT FALSE,

    da_dong_hoc_phi BOOLEAN NULL,
    da_dong_bao_hiem BOOLEAN NULL,
    da_hoan_thanh_sinh_hoat_cong_dan BOOLEAN NULL,
    muc_do_sinh_hoat_cong_dan VARCHAR(100) NULL,
    da_khao_sat_giang_day BOOLEAN NULL,

    nguon_du_lieu VARCHAR(100) NULL,
    thoi_gian_dong_bo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE (sinh_vien_id, ky_danh_gia_id),
    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id),
    FOREIGN KEY (ky_danh_gia_id) REFERENCES ky_danh_gia(id)
) ENGINE=InnoDB;

-- =========================================================
-- 6. SU KIEN, DOI TUONG, DANG KY, QR, DIEM DANH
-- =========================================================

CREATE TABLE su_kien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    ky_danh_gia_id BIGINT NULL,
    don_vi_to_chuc_id BIGINT NULL,
    tieu_chi_id BIGINT NULL,

    ten_su_kien VARCHAR(255) NOT NULL,
    mo_ta TEXT NULL,
    loai_su_kien VARCHAR(100) NULL,
    cap_su_kien VARCHAR(100) NULL,
    diem_du_kien DECIMAL(5,2) NOT NULL DEFAULT 0,

    thoi_gian_bat_dau DATETIME NOT NULL,
    thoi_gian_ket_thuc DATETIME NOT NULL,
    dia_diem VARCHAR(500) NULL,
    yeu_cau_dang_ky_truoc BOOLEAN NOT NULL DEFAULT TRUE,

    trang_thai VARCHAR(50) NOT NULL DEFAULT 'ban_nhap',
    nguoi_tao_id BIGINT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (ky_danh_gia_id) REFERENCES ky_danh_gia(id),
    FOREIGN KEY (don_vi_to_chuc_id) REFERENCES don_vi(id),
    FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id),
    FOREIGN KEY (nguoi_tao_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE doi_tuong_su_kien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    su_kien_id BIGINT NOT NULL,
    loai_doi_tuong VARCHAR(100) NOT NULL,
    doi_tuong_id BIGINT NULL,
    FOREIGN KEY (su_kien_id) REFERENCES su_kien(id)
) ENGINE=InnoDB;

CREATE TABLE dang_ky_su_kien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    su_kien_id BIGINT NOT NULL,
    sinh_vien_id BIGINT NOT NULL,
    thoi_gian_dang_ky DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'da_dang_ky',
    UNIQUE (su_kien_id, sinh_vien_id),
    FOREIGN KEY (su_kien_id) REFERENCES su_kien(id),
    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id)
) ENGINE=InnoDB;

CREATE TABLE ma_qr_su_kien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    su_kien_id BIGINT NOT NULL,
    ma_qr VARCHAR(255) NOT NULL UNIQUE,
    thoi_gian_hieu_luc_tu DATETIME NOT NULL,
    thoi_gian_hieu_luc_den DATETIME NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (su_kien_id) REFERENCES su_kien(id)
) ENGINE=InnoDB;

CREATE TABLE diem_danh_su_kien (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    su_kien_id BIGINT NOT NULL,
    sinh_vien_id BIGINT NOT NULL,
    ma_qr_su_kien_id BIGINT NULL,

    thoi_gian_diem_danh DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    dia_chi_ip VARCHAR(100) NULL,
    vi_tri_lat DECIMAL(10,7) NULL,
    vi_tri_lng DECIMAL(10,7) NULL,

    trang_thai_duyet VARCHAR(50) NOT NULL DEFAULT 'cho_duyet',
    nguoi_duyet_id BIGINT NULL,
    thoi_gian_duyet DATETIME NULL,
    ghi_chu_duyet TEXT NULL,

    UNIQUE (su_kien_id, sinh_vien_id),
    FOREIGN KEY (su_kien_id) REFERENCES su_kien(id),
    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id),
    FOREIGN KEY (ma_qr_su_kien_id) REFERENCES ma_qr_su_kien(id),
    FOREIGN KEY (nguoi_duyet_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- =========================================================
-- 7. PHIEU DANH GIA, CHI TIET DIEM, MINH CHUNG
-- =========================================================

CREATE TABLE phieu_danh_gia (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    sinh_vien_id BIGINT NOT NULL,
    ky_danh_gia_id BIGINT NOT NULL,

    tong_diem_he_thong DECIMAL(6,2) NOT NULL DEFAULT 0,
    tong_diem_sinh_vien DECIMAL(6,2) NOT NULL DEFAULT 0,
    tong_diem_lop DECIMAL(6,2) NOT NULL DEFAULT 0,
    tong_diem_co_van DECIMAL(6,2) NOT NULL DEFAULT 0,
    tong_diem_pctsv DECIMAL(6,2) NOT NULL DEFAULT 0,
    tong_diem_chinh_thuc DECIMAL(6,2) NOT NULL DEFAULT 0,

    xep_loai VARCHAR(100) NULL,
    trang_thai VARCHAR(100) NOT NULL DEFAULT 'chua_lam',

    ngay_bat_dau_lam DATETIME NULL,
    ngay_nop DATETIME NULL,
    ngay_khoa DATETIME NULL,

    UNIQUE (sinh_vien_id, ky_danh_gia_id),
    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id),
    FOREIGN KEY (ky_danh_gia_id) REFERENCES ky_danh_gia(id)
) ENGINE=InnoDB;

CREATE TABLE chi_tiet_diem_ren_luyen (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    phieu_danh_gia_id BIGINT NOT NULL,
    tieu_chi_id BIGINT NOT NULL,

    nguon_diem VARCHAR(100) NOT NULL DEFAULT 'tu_khai',

    diem_he_thong_goi_y DECIMAL(5,2) NULL,
    diem_sinh_vien_nhap DECIMAL(5,2) NULL,
    diem_lop_duyet DECIMAL(5,2) NULL,
    diem_co_van_duyet DECIMAL(5,2) NULL,
    diem_pctsv_duyet DECIMAL(5,2) NULL,
    diem_chinh_thuc DECIMAL(5,2) NULL,

    ghi_chu_sinh_vien TEXT NULL,
    ghi_chu_lop TEXT NULL,
    ghi_chu_co_van TEXT NULL,
    ghi_chu_pctsv TEXT NULL,

    trang_thai VARCHAR(100) NOT NULL DEFAULT 'dang_lam',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE (phieu_danh_gia_id, tieu_chi_id),
    FOREIGN KEY (phieu_danh_gia_id) REFERENCES phieu_danh_gia(id),
    FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id)
) ENGINE=InnoDB;

CREATE TABLE minh_chung_diem (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    chi_tiet_diem_id BIGINT NOT NULL,
    ten_tep VARCHAR(255) NOT NULL,
    duong_dan_tep VARCHAR(1000) NOT NULL,
    loai_tep VARCHAR(100) NULL,
    kich_thuoc BIGINT NULL,
    mo_ta TEXT NULL,
    nguoi_tai_len_id BIGINT NULL,
    ngay_tai_len DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (chi_tiet_diem_id) REFERENCES chi_tiet_diem_ren_luyen(id),
    FOREIGN KEY (nguoi_tai_len_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- =========================================================
-- 8. YEU CAU CONG DIEM RIENG CHO CAC TIEU CHI TU KHAI
-- =========================================================

CREATE TABLE yeu_cau_cong_diem (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    sinh_vien_id BIGINT NOT NULL,
    ky_danh_gia_id BIGINT NOT NULL,
    tieu_chi_id BIGINT NOT NULL,

    diem_de_nghi DECIMAL(5,2) NOT NULL DEFAULT 0,
    noi_dung_giai_trinh TEXT NULL,

    trang_thai VARCHAR(100) NOT NULL DEFAULT 'cho_lop_duyet',
    nguoi_duyet_hien_tai_id BIGINT NULL,

    ngay_gui DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id),
    FOREIGN KEY (ky_danh_gia_id) REFERENCES ky_danh_gia(id),
    FOREIGN KEY (tieu_chi_id) REFERENCES tieu_chi(id),
    FOREIGN KEY (nguoi_duyet_hien_tai_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE minh_chung_yeu_cau (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    yeu_cau_cong_diem_id BIGINT NOT NULL,
    ten_tep VARCHAR(255) NOT NULL,
    duong_dan_tep VARCHAR(1000) NOT NULL,
    loai_tep VARCHAR(100) NULL,
    kich_thuoc BIGINT NULL,
    mo_ta TEXT NULL,
    ngay_tai_len DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (yeu_cau_cong_diem_id) REFERENCES yeu_cau_cong_diem(id)
) ENGINE=InnoDB;

-- =========================================================
-- 9. LUONG DUYET VA LICH SU XU LY
-- =========================================================

CREATE TABLE lich_su_duyet (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,

    -- co the la phieu_danh_gia, chi_tiet_diem, yeu_cau_cong_diem, diem_danh_su_kien
    loai_doi_tuong VARCHAR(100) NOT NULL,
    doi_tuong_id BIGINT NOT NULL,

    cap_duyet VARCHAR(100) NOT NULL,
    hanh_dong VARCHAR(100) NOT NULL,
    diem_truoc DECIMAL(5,2) NULL,
    diem_sau DECIMAL(5,2) NULL,

    nguoi_thuc_hien_id BIGINT NOT NULL,
    ghi_chu TEXT NULL,
    thoi_gian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (nguoi_thuc_hien_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- =========================================================
-- 10. THONG BAO
-- =========================================================

CREATE TABLE thong_bao (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tieu_de VARCHAR(255) NOT NULL,
    noi_dung TEXT NOT NULL,
    nguoi_tao_id BIGINT NULL,
    loai_thong_bao VARCHAR(100) NULL,
    thoi_gian_gui DATETIME NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'ban_nhap',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nguoi_tao_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE doi_tuong_thong_bao (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    thong_bao_id BIGINT NOT NULL,
    loai_doi_tuong VARCHAR(100) NOT NULL,
    doi_tuong_id BIGINT NULL,
    FOREIGN KEY (thong_bao_id) REFERENCES thong_bao(id)
) ENGINE=InnoDB;

CREATE TABLE thong_bao_nguoi_dung (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    thong_bao_id BIGINT NOT NULL,
    nguoi_dung_id BIGINT NOT NULL,
    da_doc BOOLEAN NOT NULL DEFAULT FALSE,
    thoi_gian_doc DATETIME NULL,
    FOREIGN KEY (thong_bao_id) REFERENCES thong_bao(id),
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- =========================================================
-- 11. KHAI BAO INDEX PHU
-- =========================================================

CREATE INDEX idx_sinh_vien_lop ON sinh_vien(lop_id);
CREATE INDEX idx_lop_nganh ON lop(nganh_id);
CREATE INDEX idx_nganh_khoa ON nganh(khoa_id);

CREATE INDEX idx_ky_danh_gia_nam_hoc ON ky_danh_gia(nam_hoc_id);
CREATE INDEX idx_tieu_chi_bo_tieu_chi ON tieu_chi(bo_tieu_chi_id);
CREATE INDEX idx_tieu_chi_cha ON tieu_chi(tieu_chi_cha_id);

CREATE INDEX idx_phieu_sv_ky ON phieu_danh_gia(sinh_vien_id, ky_danh_gia_id);
CREATE INDEX idx_chi_tiet_phieu ON chi_tiet_diem_ren_luyen(phieu_danh_gia_id);
CREATE INDEX idx_chi_tiet_tieu_chi ON chi_tiet_diem_ren_luyen(tieu_chi_id);

CREATE INDEX idx_su_kien_ky ON su_kien(ky_danh_gia_id);
CREATE INDEX idx_diem_danh_su_kien ON diem_danh_su_kien(su_kien_id);
CREATE INDEX idx_diem_danh_sinh_vien ON diem_danh_su_kien(sinh_vien_id);

CREATE INDEX idx_yeu_cau_sv_ky ON yeu_cau_cong_diem(sinh_vien_id, ky_danh_gia_id);
CREATE INDEX idx_lich_su_duyet_doi_tuong ON lich_su_duyet(loai_doi_tuong, doi_tuong_id);

-- =========================================================
-- 12. DU LIEU MAU CHO VAI TRO
-- =========================================================

INSERT INTO vai_tro (ma_vai_tro, ten_vai_tro, mo_ta) VALUES
('admin_he_thong', 'Admin he thong', 'Quan tri ky thuat toan he thong'),
('phong_ctsv', 'Phong cong tac sinh vien', 'Quan ly ky danh gia, tieu chi, tong duyet diem'),
('nhan_vien_khoa', 'Nhan vien khoa', 'Quan ly su kien va ho tro duyet theo khoa'),
('giang_vien', 'Giang vien', 'Nhan su giang day'),
('co_van_hoc_tap', 'Co van hoc tap', 'Duyet diem ren luyen cap co van'),
('sinh_vien', 'Sinh vien', 'Xem tieu chi, tu danh gia, gui minh chung'),
('ban_can_su_lop', 'Ban can su lop', 'Duyet cap lop cho sinh vien trong lop'),
('don_vi_to_chuc', 'Don vi to chuc', 'Tao su kien, tao QR, duyet diem danh')
ON DUPLICATE KEY UPDATE ten_vai_tro = VALUES(ten_vai_tro);

INSERT INTO he_dao_tao (ma_he, ten_he, mo_ta) VALUES
('cao_dang', 'Cao dang', NULL),
('lien_thong', 'Lien thong', NULL),
('chinh_quy', 'Chinh quy', NULL),
('tu_xa', 'Tu xa', NULL)
ON DUPLICATE KEY UPDATE ten_he = VALUES(ten_he);

-- =========================================================
-- GOI Y TRANG THAI
-- =========================================================
-- nguoi_dung.trang_thai: hoat_dong, khoa, cho_xac_thuc
-- ky_danh_gia.trang_thai: chua_mo, dang_mo, dang_duyet, da_khoa, da_huy
-- phieu_danh_gia.trang_thai: chua_lam, dang_lam, da_nop, lop_da_duyet, co_van_da_duyet, pctsv_da_duyet, can_bo_sung, da_khoa
-- yeu_cau_cong_diem.trang_thai: cho_lop_duyet, lop_yeu_cau_bo_sung, cho_co_van_duyet, co_van_yeu_cau_bo_sung, cho_pctsv_duyet, duoc_duyet, tu_choi
-- diem_danh_su_kien.trang_thai_duyet: cho_duyet, hop_le, tu_choi, huy
