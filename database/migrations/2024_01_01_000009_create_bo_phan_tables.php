<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // BO_PHAN - Đơn vị / Bộ phận trong trường
        // =============================================
        Schema::create('bo_phan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_bo_phan', 30)->unique();
            $table->string('ten_bo_phan', 200);
            $table->enum('loai_bo_phan', ['Khoa', 'Bộ môn', 'Phòng ban', 'Đoàn - Hội', 'CLB', 'Khác']);
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->foreignId('clb_id')->nullable()->constrained('cau_lac_bo')->nullOnDelete();
            $table->foreignId('bo_phan_cha_id')->nullable()->constrained('bo_phan')->nullOnDelete();
            $table->text('mo_ta')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // CHUC_VU_BO_PHAN - Chức vụ trong bộ phận
        // =============================================
        Schema::create('chuc_vu_bo_phan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_chuc_vu', 30)->unique();
            $table->string('ten_chuc_vu', 150);
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });

        // =============================================
        // USER_BO_PHAN - Gán người dùng vào bộ phận
        // =============================================
        Schema::create('user_bo_phan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bo_phan_id')->constrained('bo_phan')->cascadeOnDelete();
            $table->foreignId('chuc_vu_id')->nullable()->constrained('chuc_vu_bo_phan')->nullOnDelete();
            $table->date('tu_ngay');
            $table->date('den_ngay')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'bo_phan_id', 'tu_ngay']);
            $table->index('user_id');
            $table->index('bo_phan_id');
        });

        // =============================================
        // USER_PERMISSIONS - Quyền riêng cho từng user
        // =============================================
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->boolean('duoc_cap')->default(true);
            $table->foreignId('cap_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['user_id', 'permission_id']);
            $table->index(['user_id', 'permission_id']);
        });

        // =============================================
        // BO_PHAN_PERMISSIONS - Quyền theo bộ phận
        // =============================================
        Schema::create('bo_phan_permissions', function (Blueprint $table) {
            $table->foreignId('bo_phan_id')->constrained('bo_phan')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->foreignId('cap_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['bo_phan_id', 'permission_id']);
        });

        // =============================================
        // PHAM_VI_QUYEN - Phạm vi quyền hạn
        // =============================================
        Schema::create('pham_vi_quyen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->enum('pham_vi', ['Toàn trường', 'Khoa', 'Lớp', 'CLB', 'Sự kiện', 'Cá nhân']);
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->cascadeOnDelete();
            $table->foreignId('lop_id')->nullable()->constrained('lop')->cascadeOnDelete();
            $table->foreignId('clb_id')->nullable()->constrained('cau_lac_bo')->cascadeOnDelete();
            $table->foreignId('su_kien_id')->nullable()->constrained('su_kien')->cascadeOnDelete();
            $table->foreignId('cap_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'permission_id']);
        });

        // =============================================
        // YEU_CAU_SU_KIEN - Yêu cầu tạo sự kiện
        // =============================================
        Schema::create('yeu_cau_su_kien', function (Blueprint $table) {
            $table->id();
            $table->string('ma_yc', 30)->unique();
            $table->string('ten_su_kien', 200);
            $table->text('mo_ta')->nullable();
            $table->enum('loai_su_kien', ['CLB', 'Đoàn - Hội', 'Khoa', 'Trường', 'Khác']);
            $table->foreignId('bo_phan_id')->nullable()->constrained('bo_phan')->nullOnDelete();
            $table->foreignId('clb_id')->nullable()->constrained('cau_lac_bo')->nullOnDelete();
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->foreignId('nguoi_gui')->constrained('users');
            $table->dateTime('ngay_to_chuc');
            $table->string('dia_diem', 300)->nullable();
            $table->decimal('diem_cong_du_kien', 5, 2)->default(0);
            $table->enum('trang_thai', ['Nháp', 'Chờ duyệt', 'Đã duyệt', 'Từ chối', 'Đã tạo sự kiện'])
                ->default('Nháp');
            $table->text('ly_do_tu_choi')->nullable();
            $table->timestamps();

            $table->index('trang_thai');
        });

        // =============================================
        // PHE_DUYET_YEU_CAU - Bước phê duyệt yêu cầu SK
        // =============================================
        Schema::create('phe_duyet_yeu_cau', function (Blueprint $table) {
            $table->id();
            $table->foreignId('yeu_cau_id')->constrained('yeu_cau_su_kien')->cascadeOnDelete();
            $table->integer('buoc_duyet');
            $table->foreignId('bo_phan_duyet_id')->nullable()->constrained('bo_phan')->nullOnDelete();
            $table->foreignId('nguoi_duyet')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('trang_thai', ['Chờ duyệt', 'Đã duyệt', 'Từ chối'])->default('Chờ duyệt');
            $table->text('ghi_chu')->nullable();
            $table->dateTime('ngay_duyet')->nullable();
            $table->timestamps();
        });

        // =============================================
        // DIEM_HOAT_DONG - Điểm từ hoạt động/sự kiện
        // =============================================
        Schema::create('diem_hoat_dong', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sv_id')->constrained('sinh_vien')->cascadeOnDelete();
            $table->foreignId('sk_id')->nullable()->constrained('su_kien')->nullOnDelete();
            $table->foreignId('yeu_cau_id')->nullable()->constrained('yeu_cau_su_kien')->nullOnDelete();
            $table->foreignId('tc_id')->nullable()->constrained('tieu_chi')->nullOnDelete();
            $table->decimal('diem_cong', 5, 2)->default(0);
            $table->text('ly_do')->nullable();
            $table->enum('trang_thai', ['Chờ xác nhận', 'Đã xác nhận', 'Từ chối'])->default('Chờ xác nhận');
            $table->foreignId('xac_nhan_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('ngay_xac_nhan')->nullable();
            $table->timestamps();

            $table->index('sv_id');
            $table->index('trang_thai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diem_hoat_dong');
        Schema::dropIfExists('phe_duyet_yeu_cau');
        Schema::dropIfExists('yeu_cau_su_kien');
        Schema::dropIfExists('pham_vi_quyen');
        Schema::dropIfExists('bo_phan_permissions');
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('user_bo_phan');
        Schema::dropIfExists('chuc_vu_bo_phan');
        Schema::dropIfExists('bo_phan');
    }
};
