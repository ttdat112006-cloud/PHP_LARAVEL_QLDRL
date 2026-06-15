<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // CAU_LAC_BO - Danh sách CLB (CLB)
        // =============================================
        Schema::create('cau_lac_bo', function (Blueprint $table) {
            $table->id();
            $table->string('ma_clb', 20)->unique();
            $table->string('ten_clb', 200);
            $table->text('mo_ta')->nullable();
            $table->string('logo', 300)->nullable();
            $table->date('ngay_thanh_lap')->nullable();
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // THANH_VIEN_CLB - Thành viên CLB (TV)
        // =============================================
        Schema::create('thanh_vien_clb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clb_id')->constrained('cau_lac_bo')->cascadeOnDelete();
            $table->foreignId('sv_id')->constrained('sinh_vien')->cascadeOnDelete();
            $table->enum('vai_tro', ['Thành viên', 'Ban chấp hành', 'Phó chủ nhiệm', 'Chủ nhiệm'])
                ->default('Thành viên');
            $table->date('ngay_tham_gia');
            $table->date('ngay_roi')->nullable();
            $table->boolean('trang_thai')->default(true); // 1 = đang sinh hoạt
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->unique(['clb_id', 'sv_id']);
        });

        // =============================================
        // CHI_DINH_CHU_NHIEM - Chỉ định chủ nhiệm (CN)
        // =============================================
        Schema::create('chi_dinh_chu_nhiem', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clb_id')->constrained('cau_lac_bo')->cascadeOnDelete();
            $table->foreignId('sv_id')->constrained('sinh_vien');
            $table->date('tu_ngay');
            $table->date('den_ngay')->nullable();
            $table->string('so_quyet_dinh', 100)->nullable();
            $table->text('ghi_chu')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // =============================================
        // SU_KIEN - Quản lý sự kiện (SK)
        // =============================================
        Schema::create('su_kien', function (Blueprint $table) {
            $table->id();
            $table->string('ma_sk', 30)->unique();
            $table->string('ten_sk', 200);
            $table->text('mo_ta')->nullable();
            $table->dateTime('ngay_to_chuc');
            $table->string('dia_diem', 300)->nullable();
            $table->integer('so_luong_tham_gia')->nullable();
            $table->foreignId('clb_id')->nullable()->constrained('cau_lac_bo')->nullOnDelete();
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->enum('trang_thai', ['Sắp diễn ra', 'Đang diễn ra', 'Đã kết thúc', 'Hủy'])
                ->default('Sắp diễn ra');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // =============================================
        // THAM_GIA_SU_KIEN - Đăng ký tham gia sự kiện
        // =============================================
        Schema::create('tham_gia_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
            $table->foreignId('sv_id')->constrained('sinh_vien')->cascadeOnDelete();
            $table->boolean('xac_nhan')->default(false);
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->unique(['sk_id', 'sv_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tham_gia_su_kien');
        Schema::dropIfExists('su_kien');
        Schema::dropIfExists('chi_dinh_chu_nhiem');
        Schema::dropIfExists('thanh_vien_clb');
        Schema::dropIfExists('cau_lac_bo');
    }
};
