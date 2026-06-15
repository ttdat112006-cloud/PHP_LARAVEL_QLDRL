<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // SINH_VIEN - Hồ sơ sinh viên (SV)
        // =============================================
        Schema::create('sinh_vien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('ma_sv', 20)->unique();
            $table->string('ho_ten', 150);
            $table->enum('gioi_tinh', ['Nam', 'Nữ', 'Khác'])->default('Nam');
            $table->date('ngay_sinh')->nullable();
            $table->string('so_dien_thoai', 15)->nullable();
            $table->text('dia_chi')->nullable();
            $table->foreignId('lop_id')->constrained('lop');
            $table->foreignId('khoa_id')->constrained('khoa');
            $table->foreignId('khoa_hoc_id')->constrained('khoa_hoc');
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();

            $table->index('lop_id');
            $table->index('khoa_id');
        });

        // =============================================
        // CO_VAN_HOC_TAP - Hồ sơ cố vấn học tập (CV)
        // =============================================
        Schema::create('co_van_hoc_tap', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('ma_cv', 20)->unique();
            $table->string('ho_ten', 150);
            $table->string('chuc_danh', 100)->nullable();
            $table->foreignId('khoa_id')->constrained('khoa');
            $table->string('so_dien_thoai', 15)->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // CAN_BO_CTSV - Hồ sơ cán bộ CTSV
        // =============================================
        Schema::create('can_bo_ctsv', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('ma_cb', 20)->unique();
            $table->string('ho_ten', 150);
            $table->string('chuc_vu', 100)->nullable();
            $table->string('so_dien_thoai', 15)->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // PHAN_CONG_CO_VAN - Gán cố vấn học tập (PC)
        // =============================================
        Schema::create('phan_cong_co_van', function (Blueprint $table) {
            $table->id();
            $table->foreignId('co_van_id')->constrained('co_van_hoc_tap')->cascadeOnDelete();
            $table->foreignId('lop_id')->constrained('lop');
            $table->string('hoc_ky', 20);       // HK1_2024, HK2_2024
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();

            $table->unique(['co_van_id', 'lop_id', 'hoc_ky']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phan_cong_co_van');
        Schema::dropIfExists('can_bo_ctsv');
        Schema::dropIfExists('co_van_hoc_tap');
        Schema::dropIfExists('sinh_vien');
    }
};
