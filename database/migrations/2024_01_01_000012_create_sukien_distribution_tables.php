<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('su_kien_doi_tuong')) {
            Schema::create('su_kien_doi_tuong', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
                $table->string('loai_doi_tuong', 30);
                $table->foreignId('khoa_id')->nullable()->constrained('khoa')->cascadeOnDelete();
                $table->unsignedBigInteger('nganh_id')->nullable();
                $table->foreignId('lop_id')->nullable()->constrained('lop')->cascadeOnDelete();
                $table->foreignId('khoa_hoc_id')->nullable()->constrained('khoa_hoc')->cascadeOnDelete();
                $table->foreignId('clb_id')->nullable()->constrained('cau_lac_bo')->cascadeOnDelete();
                $table->foreignId('bo_phan_id')->nullable()->constrained('bo_phan')->cascadeOnDelete();
                $table->foreignId('sv_id')->nullable()->constrained('sinh_vien')->cascadeOnDelete();
                $table->boolean('bat_buoc')->default(false);
                $table->text('ghi_chu')->nullable();
                $table->timestamps();

                $table->index(['sk_id', 'loai_doi_tuong']);
            });
        }

        if (! Schema::hasTable('su_kien_don_vi_to_chuc')) {
            Schema::create('su_kien_don_vi_to_chuc', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
                $table->foreignId('bo_phan_id')->nullable()->constrained('bo_phan')->nullOnDelete();
                $table->foreignId('clb_id')->nullable()->constrained('cau_lac_bo')->nullOnDelete();
                $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
                $table->string('vai_tro_to_chuc', 50)->default('Phối hợp');
                $table->foreignId('nguoi_phu_trach')->nullable()->constrained('users')->nullOnDelete();
                $table->text('ghi_chu')->nullable();
                $table->timestamps();

                $table->index(['sk_id', 'bo_phan_id']);
            });
        }

        if (! Schema::hasTable('phan_cong_xu_ly_su_kien')) {
            Schema::create('phan_cong_xu_ly_su_kien', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('bo_phan_id')->nullable()->constrained('bo_phan')->nullOnDelete();
                $table->string('nhiem_vu', 80);
                $table->dateTime('tu_ngay')->nullable();
                $table->dateTime('den_ngay')->nullable();
                $table->boolean('trang_thai')->default(true);
                $table->timestamps();

                $table->unique(['sk_id', 'user_id', 'nhiem_vu']);
            });
        }

        if (! Schema::hasTable('dang_ky_su_kien_chi_tiet')) {
            Schema::create('dang_ky_su_kien_chi_tiet', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tham_gia_id')->unique()->constrained('tham_gia_su_kien')->cascadeOnDelete();
                $table->string('trang_thai', 50)->default('Chờ duyệt');
                $table->dateTime('thoi_gian_checkin')->nullable();
                $table->string('hinh_thuc_checkin', 50)->nullable();
                $table->string('minh_chung_tham_gia', 300)->nullable();
                $table->text('ghi_chu_duyet')->nullable();
                $table->foreignId('nguoi_duyet')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('su_kien_cau_hinh_diem')) {
            Schema::create('su_kien_cau_hinh_diem', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
                $table->foreignId('tieu_chi_id')->constrained('tieu_chi')->cascadeOnDelete();
                $table->decimal('diem_cong', 5, 2)->default(0);
                $table->decimal('diem_toi_da', 5, 2)->nullable();
                $table->string('dieu_kien_nhan_diem', 80)->default('Hoàn thành');
                $table->boolean('tu_dong_cong')->default(false);
                $table->text('ghi_chu')->nullable();
                $table->timestamps();

                $table->unique(['sk_id', 'tieu_chi_id']);
            });
        }

        if (! Schema::hasTable('su_kien_diem_cong_sinh_vien')) {
            Schema::create('su_kien_diem_cong_sinh_vien', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
                $table->foreignId('sv_id')->constrained('sinh_vien')->cascadeOnDelete();
                $table->foreignId('tieu_chi_id')->constrained('tieu_chi')->cascadeOnDelete();
                $table->foreignId('phieu_id')->nullable()->constrained('phieu_danh_gia')->nullOnDelete();
                $table->decimal('diem_de_xuat', 5, 2)->default(0);
                $table->decimal('diem_duyet', 5, 2)->nullable();
                $table->string('trang_thai', 80)->default('Chờ duyệt');
                $table->foreignId('nguoi_de_xuat')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('nguoi_duyet_cv')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('nguoi_duyet_ctsv')->nullable()->constrained('users')->nullOnDelete();
                $table->text('ghi_chu')->nullable();
                $table->dateTime('ngay_de_xuat')->nullable();
                $table->dateTime('ngay_duyet_cv')->nullable();
                $table->dateTime('ngay_duyet_ctsv')->nullable();
                $table->timestamps();

                $table->unique(['sk_id', 'sv_id', 'tieu_chi_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('su_kien_diem_cong_sinh_vien');
        Schema::dropIfExists('su_kien_cau_hinh_diem');
        Schema::dropIfExists('dang_ky_su_kien_chi_tiet');
        Schema::dropIfExists('phan_cong_xu_ly_su_kien');
        Schema::dropIfExists('su_kien_don_vi_to_chuc');
        Schema::dropIfExists('su_kien_doi_tuong');
    }
};
