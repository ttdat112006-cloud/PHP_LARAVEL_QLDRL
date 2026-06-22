<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ma_qr_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('su_kien_id')->constrained('su_kien')->cascadeOnDelete();
            $table->string('ma_qr', 64)->unique();
            $table->dateTime('thoi_gian_hieu_luc_tu');
            $table->dateTime('thoi_gian_hieu_luc_den');
            $table->string('trang_thai', 30)->default('Hoạt động');
            $table->foreignId('tao_boi')->constrained('users');
            $table->timestamps();

            $table->index(['su_kien_id', 'trang_thai']);
        });

        Schema::create('diem_danh_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('su_kien_id')->constrained('su_kien')->cascadeOnDelete();
            $table->foreignId('sinh_vien_id')->constrained('sinh_vien')->cascadeOnDelete();
            $table->foreignId('ma_qr_su_kien_id')->constrained('ma_qr_su_kien')->cascadeOnDelete();
            $table->dateTime('thoi_gian_quet');
            $table->dateTime('han_xac_nhan');
            $table->dateTime('thoi_gian_xac_nhan')->nullable();
            $table->string('anh_xac_nhan', 500)->nullable();
            $table->string('dia_chi_ip', 45)->nullable();
            $table->decimal('vi_tri_lat', 10, 7)->nullable();
            $table->decimal('vi_tri_lng', 10, 7)->nullable();
            $table->string('trang_thai_duyet', 40)->default('Chờ chụp ảnh');
            $table->foreignId('nguoi_duyet_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('thoi_gian_duyet')->nullable();
            $table->text('ghi_chu_duyet')->nullable();
            $table->timestamps();

            $table->unique(['su_kien_id', 'sinh_vien_id']);
            $table->index(['su_kien_id', 'trang_thai_duyet']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diem_danh_su_kien');
        Schema::dropIfExists('ma_qr_su_kien');
    }
};
