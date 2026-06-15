<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // DOT_DANH_GIA - Đợt đánh giá (DOT)
        // =============================================
        Schema::create('dot_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->string('ma_dot', 30)->unique();
            $table->string('ten_dot', 200);
            $table->string('hoc_ky', 20);        // HK1_2024
            $table->string('nam_hoc', 10);        // 2024-2025
            $table->foreignId('quy_tac_id')->constrained('quy_tac_tinh_diem');
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->enum('trang_thai', ['Chưa mở', 'Đang mở', 'Đã đóng', 'Đã khóa'])
                ->default('Chưa mở');
            $table->text('mo_ta')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index('hoc_ky');
            $table->index('trang_thai');
        });

        // =============================================
        // MO_DONG_DOT - Lịch sử mở/đóng đợt (MO)
        // =============================================
        Schema::create('mo_dong_dot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dot_id')->constrained('dot_danh_gia')->cascadeOnDelete();
            $table->enum('doi_tuong', ['Tất cả', 'Khoa', 'Lớp'])->default('Tất cả');
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->foreignId('lop_id')->nullable()->constrained('lop')->nullOnDelete();
            $table->enum('hanh_dong', ['Mở', 'Đóng'])->default('Mở');
            $table->text('ghi_chu')->nullable();
            $table->foreignId('thuc_hien_boi')->constrained('users');
            $table->timestamps();
        });

        // =============================================
        // GIA_HAN_THOI_GIAN - Gia hạn nộp phiếu (GH)
        // =============================================
        Schema::create('gia_han_thoi_gian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dot_id')->constrained('dot_danh_gia')->cascadeOnDelete();
            $table->enum('doi_tuong', ['Khoa', 'Lớp', 'Sinh viên'])->default('Lớp');
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->foreignId('lop_id')->nullable()->constrained('lop')->nullOnDelete();
            $table->foreignId('sv_id')->nullable()->constrained('sinh_vien')->nullOnDelete();
            $table->date('ngay_gia_han');
            $table->text('ly_do')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gia_han_thoi_gian');
        Schema::dropIfExists('mo_dong_dot');
        Schema::dropIfExists('dot_danh_gia');
    }
};
