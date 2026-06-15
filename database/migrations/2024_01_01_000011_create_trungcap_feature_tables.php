<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('phieu_danh_gia')) {
            Schema::table('phieu_danh_gia', function (Blueprint $table) {
                if (! Schema::hasColumn('phieu_danh_gia', 'trang_thai_quy_trinh')) {
                    $table->string('trang_thai_quy_trinh', 100)->default('Nháp')->after('trang_thai');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'da_khoa')) {
                    $table->boolean('da_khoa')->default(false)->after('trang_thai_quy_trinh');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'ban_can_su_id')) {
                    $table->foreignId('ban_can_su_id')->nullable()->after('sv_id')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'co_van_duyet_id')) {
                    $table->foreignId('co_van_duyet_id')->nullable()->after('ban_can_su_id')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'ctsv_chot_id')) {
                    $table->foreignId('ctsv_chot_id')->nullable()->after('co_van_duyet_id')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'ngay_bcs_xac_nhan')) {
                    $table->timestamp('ngay_bcs_xac_nhan')->nullable()->after('ngay_nop');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'ngay_co_van_duyet')) {
                    $table->timestamp('ngay_co_van_duyet')->nullable()->after('ngay_bcs_xac_nhan');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'ngay_ctsv_chot')) {
                    $table->timestamp('ngay_ctsv_chot')->nullable()->after('ngay_co_van_duyet');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'khoa_luc')) {
                    $table->timestamp('khoa_luc')->nullable()->after('da_khoa');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'khoa_boi')) {
                    $table->foreignId('khoa_boi')->nullable()->after('khoa_luc')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'mo_khoa_luc')) {
                    $table->timestamp('mo_khoa_luc')->nullable()->after('khoa_boi');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'mo_khoa_boi')) {
                    $table->foreignId('mo_khoa_boi')->nullable()->after('mo_khoa_luc')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'ly_do_mo_khoa')) {
                    $table->text('ly_do_mo_khoa')->nullable()->after('mo_khoa_boi');
                }
                if (! Schema::hasColumn('phieu_danh_gia', 'xep_loai_tu_dong')) {
                    $table->string('xep_loai_tu_dong', 50)->nullable()->after('xep_loai');
                }
            });
        }

        if (! Schema::hasTable('lich_su_duyet_phieu')) {
            Schema::create('lich_su_duyet_phieu', function (Blueprint $table) {
                $table->id();
                $table->foreignId('phieu_id')->constrained('phieu_danh_gia')->cascadeOnDelete();
                $table->foreignId('nguoi_duyet_id')->constrained('users');
                $table->string('cap_duyet', 100);
                $table->string('hanh_dong', 50);
                $table->text('ghi_chu')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('thoi_gian_khieu_nai')) {
            Schema::create('thoi_gian_khieu_nai', function (Blueprint $table) {
                $table->id();
                $table->foreignId('dot_id')->constrained('dot_danh_gia')->cascadeOnDelete();
                $table->foreignId('hoc_ky_id')->nullable()->constrained('hoc_ky')->nullOnDelete();
                $table->timestamp('ngay_bat_dau');
                $table->timestamp('ngay_ket_thuc');
                $table->string('trang_thai', 50)->default('Chưa mở');
                $table->text('ghi_chu')->nullable();
                $table->foreignId('tao_boi')->constrained('users');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('khieu_nai')) {
            Schema::table('khieu_nai', function (Blueprint $table) {
                if (! Schema::hasColumn('khieu_nai', 'loai_khieu_nai')) {
                    $table->string('loai_khieu_nai', 50)->default('Theo tiêu chí')->after('phieu_id');
                }
                if (! Schema::hasColumn('khieu_nai', 'thoi_gian_khieu_nai_id')) {
                    $table->foreignId('thoi_gian_khieu_nai_id')->nullable()->after('diem_de_nghi')->constrained('thoi_gian_khieu_nai')->nullOnDelete();
                }
            });
        }

        if (! Schema::hasTable('lich_su_xu_ly_khieu_nai')) {
            Schema::create('lich_su_xu_ly_khieu_nai', function (Blueprint $table) {
                $table->id();
                $table->foreignId('khieu_nai_id')->constrained('khieu_nai')->cascadeOnDelete();
                $table->foreignId('nguoi_xu_ly_id')->constrained('users');
                $table->string('trang_thai_truoc', 100)->nullable();
                $table->string('trang_thai_sau', 100);
                $table->text('noi_dung_xu_ly')->nullable();
                $table->decimal('diem_truoc', 5, 2)->nullable();
                $table->decimal('diem_sau', 5, 2)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('lich_su_khoa_mo_ket_qua')) {
            Schema::create('lich_su_khoa_mo_ket_qua', function (Blueprint $table) {
                $table->id();
                $table->foreignId('phieu_id')->nullable()->constrained('phieu_danh_gia')->nullOnDelete();
                $table->foreignId('dot_id')->nullable()->constrained('dot_danh_gia')->nullOnDelete();
                $table->foreignId('lop_id')->nullable()->constrained('lop')->nullOnDelete();
                $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
                $table->string('hanh_dong', 50);
                $table->foreignId('thuc_hien_boi')->constrained('users');
                $table->text('ly_do')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cau_hinh_xep_loai')) {
            Schema::create('cau_hinh_xep_loai', function (Blueprint $table) {
                $table->id();
                $table->foreignId('nam_hoc_id')->constrained('nam_hoc')->cascadeOnDelete();
                $table->string('xep_loai', 50);
                $table->decimal('diem_tu', 5, 2);
                $table->decimal('diem_den', 5, 2);
                $table->text('ghi_chu')->nullable();
                $table->timestamps();

                $table->unique(['nam_hoc_id', 'xep_loai']);
            });
        }

        if (! Schema::hasTable('lich_su_thay_doi_diem')) {
            Schema::create('lich_su_thay_doi_diem', function (Blueprint $table) {
                $table->id();
                $table->foreignId('phieu_id')->constrained('phieu_danh_gia')->cascadeOnDelete();
                $table->foreignId('chi_tiet_id')->nullable()->constrained('chi_tiet_danh_gia')->nullOnDelete();
                $table->foreignId('tieu_chi_id')->constrained('tieu_chi');
                $table->foreignId('nguoi_sua_id')->constrained('users');
                $table->string('vai_tro_sua', 50);
                $table->decimal('diem_truoc', 5, 2)->nullable();
                $table->decimal('diem_sau', 5, 2)->nullable();
                $table->text('ly_do')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_thay_doi_diem');
        Schema::dropIfExists('cau_hinh_xep_loai');
        Schema::dropIfExists('lich_su_khoa_mo_ket_qua');
        Schema::dropIfExists('lich_su_xu_ly_khieu_nai');
        Schema::dropIfExists('thoi_gian_khieu_nai');
        Schema::dropIfExists('lich_su_duyet_phieu');
    }
};
