<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // KHOA - Quản lý khoa
        // =============================================
        Schema::create('khoa', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khoa', 20)->unique();
            $table->string('ten_khoa', 150);
            $table->text('mo_ta')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // KHOA_HOC - Quản lý khóa học (niên khóa)
        // =============================================
        Schema::create('khoa_hoc', function (Blueprint $table) {
            $table->id();
            $table->string('ma_kh', 20)->unique();
            $table->string('ten_kh', 100);      // Khóa 2021-2025
            $table->year('nam_bat_dau');
            $table->year('nam_ket_thuc')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // LOP - Quản lý lớp học
        // =============================================
        Schema::create('lop', function (Blueprint $table) {
            $table->id();
            $table->string('ma_lop', 20)->unique();
            $table->string('ten_lop', 100);
            $table->foreignId('khoa_id')->constrained('khoa');
            $table->foreignId('khoa_hoc_id')->constrained('khoa_hoc');
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lop');
        Schema::dropIfExists('khoa_hoc');
        Schema::dropIfExists('khoa');
    }
};
