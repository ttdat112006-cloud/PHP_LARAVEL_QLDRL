<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nguoi_dung', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('mat_khau_hash');
            $table->boolean('da_xac_thuc_email')->default(false);
            $table->string('trang_thai', 50)->default('hoat_dong');
            $table->dateTime('lan_dang_nhap_cuoi')->nullable();
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('vai_tro', function (Blueprint $table) {
            $table->id();
            $table->string('ma_vai_tro', 100)->unique();
            $table->string('ten_vai_tro');
            $table->text('mo_ta')->nullable();
            $table->dateTime('ngay_tao')->useCurrent();
        });

        Schema::create('quyen', function (Blueprint $table) {
            $table->id();
            $table->string('ma_quyen', 100)->unique();
            $table->string('ten_quyen');
            $table->text('mo_ta')->nullable();
        });

        Schema::create('vai_tro_quyen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vai_tro_id')->constrained('vai_tro');
            $table->foreignId('quyen_id')->constrained('quyen');

            $table->unique(['vai_tro_id', 'quyen_id']);
        });

        Schema::create('nguoi_dung_vai_tro', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nguoi_dung_id')->constrained('nguoi_dung');
            $table->foreignId('vai_tro_id')->constrained('vai_tro');
            $table->string('loai_pham_vi', 50)->default('toan_truong');
            $table->unsignedBigInteger('pham_vi_id')->nullable();
            $table->date('ngay_bat_dau')->nullable();
            $table->date('ngay_ket_thuc')->nullable();
            $table->string('trang_thai', 50)->default('hoat_dong');

            $table->unique(['nguoi_dung_id', 'vai_tro_id', 'loai_pham_vi', 'pham_vi_id'], 'uq_nd_vt_pham_vi');
        });

        Schema::create('don_vi', function (Blueprint $table) {
            $table->id();
            $table->string('ma_don_vi', 100)->unique();
            $table->string('ten_don_vi');
            $table->string('loai_don_vi', 50);
            $table->foreignId('don_vi_cha_id')->nullable()->constrained('don_vi');
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('khoa', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khoa', 100)->unique();
            $table->string('ten_khoa');
            $table->foreignId('don_vi_id')->nullable()->constrained('don_vi');
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('nganh', function (Blueprint $table) {
            $table->id();
            $table->foreignId('khoa_id')->constrained('khoa');
            $table->string('ma_nganh', 100)->unique();
            $table->string('ten_nganh');
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('he_dao_tao', function (Blueprint $table) {
            $table->id();
            $table->string('ma_he', 100)->unique();
            $table->string('ten_he');
            $table->text('mo_ta')->nullable();
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('lop', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nganh_id')->constrained('nganh');
            $table->foreignId('he_dao_tao_id')->constrained('he_dao_tao');
            $table->string('ma_lop', 100)->unique();
            $table->string('ten_lop');
            $table->string('khoa_hoc', 50)->nullable();
            $table->year('nam_nhap_hoc')->nullable();
            $table->string('trang_thai', 50)->default('hoat_dong');

            $table->index('nganh_id', 'idx_lop_nganh');
        });

        Schema::create('sinh_vien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nguoi_dung_id')->unique()->constrained('nguoi_dung');
            $table->foreignId('lop_id')->constrained('lop');
            $table->string('ma_sinh_vien', 100)->unique();
            $table->string('ho_ten');
            $table->date('ngay_sinh')->nullable();
            $table->string('gioi_tinh', 20)->nullable();
            $table->string('so_dien_thoai', 30)->nullable();
            $table->text('dia_chi')->nullable();
            $table->string('trang_thai_hoc_tap', 50)->default('dang_hoc');
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();

            $table->index('lop_id', 'idx_sinh_vien_lop');
        });

        Schema::create('sinh_vien_vai_tro_lop', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('lop_id')->constrained('lop');
            $table->string('vai_tro_lop', 100);
            $table->date('tu_ngay')->nullable();
            $table->date('den_ngay')->nullable();
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('nhan_su', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nguoi_dung_id')->unique()->constrained('nguoi_dung');
            $table->foreignId('don_vi_id')->nullable()->constrained('don_vi');
            $table->string('ma_nhan_su', 100)->unique();
            $table->string('ho_ten');
            $table->string('so_dien_thoai', 30)->nullable();
            $table->string('chuc_vu')->nullable();
            $table->string('loai_nhan_su', 100)->default('nhan_vien');
            $table->string('trang_thai', 50)->default('hoat_dong');
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('ho_so_giang_vien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nhan_su_id')->unique()->constrained('nhan_su');
            $table->string('hoc_vi', 100)->nullable();
            $table->string('bo_mon')->nullable();
            $table->string('chuyen_nganh')->nullable();
        });

        Schema::create('nam_hoc', function (Blueprint $table) {
            $table->id();
            $table->string('ten_nam_hoc', 50)->unique();
            $table->year('nam_bat_dau');
            $table->year('nam_ket_thuc');
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('phan_cong_co_van', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nhan_su_id')->constrained('nhan_su');
            $table->foreignId('lop_id')->constrained('lop');
            $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
            $table->string('hoc_ky', 50);
            $table->string('trang_thai', 50)->default('hoat_dong');

            $table->unique(['nhan_su_id', 'lop_id', 'nam_hoc_id', 'hoc_ky']);
        });

        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->id();
            $table->string('ma_mon_hoc', 100)->unique();
            $table->string('ten_mon_hoc');
            $table->integer('so_tin_chi');
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('lop_hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_lop_hoc_phan', 100)->unique();
            $table->foreignId('mon_hoc_id')->constrained('mon_hoc');
            $table->foreignId('nhan_su_id')->constrained('nhan_su');
            $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
            $table->string('hoc_ky', 50);
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('sinh_vien_lop_hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('lop_hoc_phan_id')->constrained('lop_hoc_phan');
            $table->decimal('diem_gpa', 4, 2)->nullable();
            $table->string('trang_thai', 50)->default('hoat_dong');

            $table->unique(['sinh_vien_id', 'lop_hoc_phan_id']);
        });

        Schema::create('diem_danh_lop_hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('lop_hoc_phan_id')->constrained('lop_hoc_phan');
            $table->date('ngay_hoc');
            $table->string('trang_thai', 50)->default('co_mat'); // co_mat, vang_co_phep, vang_khong_phep, muon
            $table->text('ghi_chu')->nullable();

            $table->unique(['sinh_vien_id', 'lop_hoc_phan_id', 'ngay_hoc'], 'uq_sv_lhp_ngay');
        });

        Schema::create('bao_cao_vi_pham_lop_hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('lop_hoc_phan_id')->constrained('lop_hoc_phan');
            $table->date('ngay_vi_pham');
            $table->text('noi_dung_vi_pham');
            $table->string('muc_do', 50)->default('nhe'); // nhe, trung_binh, nghiem_trong
            $table->foreignId('nguoi_bao_cao_id')->constrained('nguoi_dung');
        });

        Schema::create('bo_tieu_chi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nam_hoc_id')->nullable()->constrained('nam_hoc');
            $table->string('ten_bo_tieu_chi');
            $table->text('mo_ta')->nullable();
            $table->integer('phien_ban')->default(1);
            $table->string('trang_thai', 50)->default('ban_nhap');
            $table->foreignId('nguoi_tao_id')->nullable()->constrained('nguoi_dung');
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('ky_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
            $table->foreignId('bo_tieu_chi_id')->constrained('bo_tieu_chi');
            $table->string('hoc_ky', 50);
            $table->string('ten_ky_danh_gia');
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->dateTime('han_sinh_vien_tu_danh_gia')->nullable();
            $table->dateTime('han_lop_duyet')->nullable();
            $table->dateTime('han_co_van_duyet')->nullable();
            $table->dateTime('han_pctsv_duyet')->nullable();
            $table->string('trang_thai', 50)->default('chua_mo');
            $table->foreignId('nguoi_tao_id')->nullable()->constrained('nguoi_dung');
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();

            $table->index('nam_hoc_id', 'idx_ky_danh_gia_nam_hoc');
        });

        Schema::create('tieu_chi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bo_tieu_chi_id')->constrained('bo_tieu_chi');
            $table->foreignId('tieu_chi_cha_id')->nullable()->constrained('tieu_chi');
            $table->string('ma_tieu_chi', 100);
            $table->string('ten_tieu_chi', 500);
            $table->text('mo_ta')->nullable();
            $table->decimal('diem_toi_da', 5, 2)->nullable();
            $table->decimal('diem_toi_thieu', 5, 2)->nullable()->default(0);
            $table->string('kieu_tinh_diem', 100)->default('cong_diem');
            $table->string('nguon_diem', 100)->default('tu_khai');
            $table->boolean('bat_buoc_minh_chung')->default(false);
            $table->boolean('cho_phep_sinh_vien_tu_khai')->default(true);
            $table->boolean('cho_phep_vuot_diem_toi_da')->default(false);
            $table->integer('thu_tu')->default(0);
            $table->integer('cap_do')->default(1);
            $table->string('trang_thai', 50)->default('hoat_dong');

            $table->unique(['bo_tieu_chi_id', 'ma_tieu_chi']);
            $table->index('bo_tieu_chi_id', 'idx_tieu_chi_bo_tieu_chi');
            $table->index('tieu_chi_cha_id', 'idx_tieu_chi_cha');
        });

        Schema::create('quy_tac_tinh_diem', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tieu_chi_id')->constrained('tieu_chi');
            $table->string('ten_quy_tac');
            $table->string('ma_du_lieu', 100)->nullable();
            $table->string('toan_tu', 50)->nullable();
            $table->string('gia_tri_so_sanh')->nullable();
            $table->decimal('diem_ket_qua', 5, 2)->default(0);
            $table->integer('do_uu_tien')->default(0);
            $table->string('trang_thai', 50)->default('hoat_dong');
        });

        Schema::create('du_lieu_hoc_tap', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('ky_danh_gia_id')->constrained('ky_danh_gia');
            $table->decimal('diem_trung_binh', 4, 2)->nullable();
            $table->string('xep_loai_hoc_tap', 100)->nullable();
            $table->decimal('diem_trung_binh_hoc_ky_truoc', 4, 2)->nullable();
            $table->integer('so_buoi_vang')->default(0);
            $table->boolean('co_vi_pham_quy_che_thi')->default(false);
            $table->boolean('co_vi_pham_phap_luat')->default(false);
            $table->boolean('da_dong_hoc_phi')->nullable();
            $table->boolean('da_dong_bao_hiem')->nullable();
            $table->boolean('da_hoan_thanh_sinh_hoat_cong_dan')->nullable();
            $table->string('muc_do_sinh_hoat_cong_dan', 100)->nullable();
            $table->boolean('da_khao_sat_giang_day')->nullable();
            $table->string('nguon_du_lieu', 100)->nullable();
            $table->dateTime('thoi_gian_dong_bo')->useCurrent();

            $table->unique(['sinh_vien_id', 'ky_danh_gia_id']);
        });

        Schema::create('su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ky_danh_gia_id')->nullable()->constrained('ky_danh_gia');
            $table->foreignId('don_vi_to_chuc_id')->nullable()->constrained('don_vi');
            $table->foreignId('tieu_chi_id')->nullable()->constrained('tieu_chi');
            $table->string('ten_su_kien');
            $table->text('mo_ta')->nullable();
            $table->string('loai_su_kien', 100)->nullable();
            $table->string('cap_su_kien', 100)->nullable();
            $table->decimal('diem_du_kien', 5, 2)->default(0);
            $table->dateTime('thoi_gian_bat_dau');
            $table->dateTime('thoi_gian_ket_thuc');
            $table->string('dia_diem', 500)->nullable();
            $table->boolean('yeu_cau_dang_ky_truoc')->default(true);
            $table->string('trang_thai', 50)->default('ban_nhap');
            $table->string('trang_thai_duyet', 50)->default('cho_duyet'); // cho_duyet, da_duyet, tu_choi
            $table->foreignId('nguoi_duyet_id')->nullable()->constrained('nguoi_dung');
            $table->text('ly_do_tu_choi')->nullable();
            $table->text('doi_tuong_loc')->nullable(); // JSON filter
            $table->foreignId('nguoi_tao_id')->nullable()->constrained('nguoi_dung');
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();

            $table->index('ky_danh_gia_id', 'idx_su_kien_ky');
        });

        Schema::create('doi_tuong_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('su_kien_id')->constrained('su_kien');
            $table->string('loai_doi_tuong', 100);
            $table->unsignedBigInteger('doi_tuong_id')->nullable();
        });

        Schema::create('dang_ky_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('su_kien_id')->constrained('su_kien');
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->dateTime('thoi_gian_dang_ky')->useCurrent();
            $table->string('trang_thai', 50)->default('da_dang_ky');

            $table->unique(['su_kien_id', 'sinh_vien_id']);
        });

        Schema::create('ma_qr_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('su_kien_id')->constrained('su_kien');
            $table->string('ma_qr')->unique();
            $table->dateTime('thoi_gian_hieu_luc_tu');
            $table->dateTime('thoi_gian_hieu_luc_den');
            $table->string('trang_thai', 50)->default('hoat_dong');
            $table->dateTime('ngay_tao')->useCurrent();
        });

        Schema::create('diem_danh_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('su_kien_id')->constrained('su_kien');
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('ma_qr_su_kien_id')->nullable()->constrained('ma_qr_su_kien');
            $table->dateTime('thoi_gian_diem_danh')->useCurrent();
            $table->string('dia_chi_ip', 100)->nullable();
            $table->decimal('vi_tri_lat', 10, 7)->nullable();
            $table->decimal('vi_tri_lng', 10, 7)->nullable();
            $table->string('trang_thai_duyet', 50)->default('cho_duyet');
            $table->string('loai_tham_gia', 50)->default('nguoi_xem'); // nguoi_xem, nguoi_choi
            $table->decimal('diem_thuong', 5, 2)->default(0);
            $table->foreignId('nguoi_duyet_id')->nullable()->constrained('nguoi_dung');
            $table->dateTime('thoi_gian_duyet')->nullable();
            $table->text('ghi_chu_duyet')->nullable();

            $table->unique(['su_kien_id', 'sinh_vien_id']);
            $table->index('su_kien_id', 'idx_diem_danh_su_kien');
            $table->index('sinh_vien_id', 'idx_diem_danh_sinh_vien');
        });

        Schema::create('phieu_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('ky_danh_gia_id')->constrained('ky_danh_gia');
            $table->decimal('tong_diem_he_thong', 6, 2)->default(0);
            $table->decimal('tong_diem_sinh_vien', 6, 2)->default(0);
            $table->decimal('tong_diem_lop', 6, 2)->default(0);
            $table->decimal('tong_diem_co_van', 6, 2)->default(0);
            $table->decimal('tong_diem_pctsv', 6, 2)->default(0);
            $table->decimal('tong_diem_chinh_thuc', 6, 2)->default(0);
            $table->string('xep_loai', 100)->nullable();
            $table->string('trang_thai', 100)->default('chua_lam');
            $table->dateTime('ngay_bat_dau_lam')->nullable();
            $table->dateTime('ngay_nop')->nullable();
            $table->dateTime('ngay_khoa')->nullable();

            $table->unique(['sinh_vien_id', 'ky_danh_gia_id']);
            $table->index(['sinh_vien_id', 'ky_danh_gia_id'], 'idx_phieu_sv_ky');
        });

        Schema::create('chi_tiet_diem_ren_luyen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phieu_danh_gia_id')->constrained('phieu_danh_gia');
            $table->foreignId('tieu_chi_id')->constrained('tieu_chi');
            $table->string('nguon_diem', 100)->default('tu_khai');
            $table->decimal('diem_he_thong_goi_y', 5, 2)->nullable();
            $table->decimal('diem_sinh_vien_nhap', 5, 2)->nullable();
            $table->decimal('diem_lop_duyet', 5, 2)->nullable();
            $table->decimal('diem_co_van_duyet', 5, 2)->nullable();
            $table->decimal('diem_pctsv_duyet', 5, 2)->nullable();
            $table->decimal('diem_chinh_thuc', 5, 2)->nullable();
            $table->text('ghi_chu_sinh_vien')->nullable();
            $table->text('ghi_chu_lop')->nullable();
            $table->text('ghi_chu_co_van')->nullable();
            $table->text('ghi_chu_pctsv')->nullable();
            $table->string('trang_thai', 100)->default('dang_lam');
            $table->dateTime('ngay_tao')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['phieu_danh_gia_id', 'tieu_chi_id']);
            $table->index('phieu_danh_gia_id', 'idx_chi_tiet_phieu');
            $table->index('tieu_chi_id', 'idx_chi_tiet_tieu_chi');
        });

        Schema::create('minh_chung_diem', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chi_tiet_diem_id')->constrained('chi_tiet_diem_ren_luyen');
            $table->string('ten_tep');
            $table->string('duong_dan_tep', 1000);
            $table->string('loai_tep', 100)->nullable();
            $table->unsignedBigInteger('kich_thuoc')->nullable();
            $table->text('mo_ta')->nullable();
            $table->foreignId('nguoi_tai_len_id')->nullable()->constrained('nguoi_dung');
            $table->dateTime('ngay_tai_len')->useCurrent();
        });

        Schema::create('yeu_cau_cong_diem', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien');
            $table->foreignId('ky_danh_gia_id')->constrained('ky_danh_gia');
            $table->foreignId('tieu_chi_id')->constrained('tieu_chi');
            $table->decimal('diem_de_nghi', 5, 2)->default(0);
            $table->text('noi_dung_giai_trinh')->nullable();
            $table->string('trang_thai', 100)->default('cho_lop_duyet');
            $table->foreignId('nguoi_duyet_hien_tai_id')->nullable()->constrained('nguoi_dung');
            $table->dateTime('ngay_gui')->useCurrent();
            $table->dateTime('ngay_cap_nhat')->useCurrent()->useCurrentOnUpdate();

            $table->index(['sinh_vien_id', 'ky_danh_gia_id'], 'idx_yeu_cau_sv_ky');
        });

        Schema::create('minh_chung_yeu_cau', function (Blueprint $table) {
            $table->id();
            $table->foreignId('yeu_cau_cong_diem_id')->constrained('yeu_cau_cong_diem');
            $table->string('ten_tep');
            $table->string('duong_dan_tep', 1000);
            $table->string('loai_tep', 100)->nullable();
            $table->unsignedBigInteger('kich_thuoc')->nullable();
            $table->text('mo_ta')->nullable();
            $table->dateTime('ngay_tai_len')->useCurrent();
        });

        Schema::create('lich_su_duyet', function (Blueprint $table) {
            $table->id();
            $table->string('loai_doi_tuong', 100);
            $table->unsignedBigInteger('doi_tuong_id');
            $table->string('cap_duyet', 100);
            $table->string('hanh_dong', 100);
            $table->decimal('diem_truoc', 5, 2)->nullable();
            $table->decimal('diem_sau', 5, 2)->nullable();
            $table->foreignId('nguoi_thuc_hien_id')->constrained('nguoi_dung');
            $table->text('ghi_chu')->nullable();
            $table->dateTime('thoi_gian')->useCurrent();

            $table->index(['loai_doi_tuong', 'doi_tuong_id'], 'idx_lich_su_duyet_doi_tuong');
        });

        Schema::create('thong_bao', function (Blueprint $table) {
            $table->id();
            $table->string('tieu_de');
            $table->text('noi_dung');
            $table->foreignId('nguoi_tao_id')->nullable()->constrained('nguoi_dung');
            $table->string('loai_thong_bao', 100)->nullable();
            $table->dateTime('thoi_gian_gui')->nullable();
            $table->string('trang_thai', 50)->default('ban_nhap');
            $table->dateTime('ngay_tao')->useCurrent();
        });

        Schema::create('doi_tuong_thong_bao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thong_bao_id')->constrained('thong_bao');
            $table->string('loai_doi_tuong', 100);
            $table->unsignedBigInteger('doi_tuong_id')->nullable();
        });

        Schema::create('thong_bao_nguoi_dung', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thong_bao_id')->constrained('thong_bao');
            $table->foreignId('nguoi_dung_id')->constrained('nguoi_dung');
            $table->boolean('da_doc')->default(false);
            $table->dateTime('thoi_gian_doc')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bao_cao_vi_pham_lop_hoc_phan');
        Schema::dropIfExists('diem_danh_lop_hoc_phan');
        Schema::dropIfExists('sinh_vien_lop_hoc_phan');
        Schema::dropIfExists('lop_hoc_phan');
        Schema::dropIfExists('mon_hoc');
        Schema::dropIfExists('thong_bao_nguoi_dung');
        Schema::dropIfExists('doi_tuong_thong_bao');
        Schema::dropIfExists('thong_bao');
        Schema::dropIfExists('lich_su_duyet');
        Schema::dropIfExists('minh_chung_yeu_cau');
        Schema::dropIfExists('yeu_cau_cong_diem');
        Schema::dropIfExists('minh_chung_diem');
        Schema::dropIfExists('chi_tiet_diem_ren_luyen');
        Schema::dropIfExists('phieu_danh_gia');
        Schema::dropIfExists('diem_danh_su_kien');
        Schema::dropIfExists('ma_qr_su_kien');
        Schema::dropIfExists('dang_ky_su_kien');
        Schema::dropIfExists('doi_tuong_su_kien');
        Schema::dropIfExists('su_kien');
        Schema::dropIfExists('du_lieu_hoc_tap');
        Schema::dropIfExists('quy_tac_tinh_diem');
        Schema::dropIfExists('tieu_chi');
        Schema::dropIfExists('ky_danh_gia');
        Schema::dropIfExists('bo_tieu_chi');
        Schema::dropIfExists('phan_cong_co_van');
        Schema::dropIfExists('nam_hoc');
        Schema::dropIfExists('ho_so_giang_vien');
        Schema::dropIfExists('nhan_su');
        Schema::dropIfExists('sinh_vien_vai_tro_lop');
        Schema::dropIfExists('sinh_vien');
        Schema::dropIfExists('lop');
        Schema::dropIfExists('he_dao_tao');
        Schema::dropIfExists('nganh');
        Schema::dropIfExists('khoa');
        Schema::dropIfExists('don_vi');
        Schema::dropIfExists('nguoi_dung_vai_tro');
        Schema::dropIfExists('vai_tro_quyen');
        Schema::dropIfExists('quyen');
        Schema::dropIfExists('vai_tro');
        Schema::dropIfExists('nguoi_dung');
    }
};
