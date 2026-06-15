<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // BO_TIEU_CHI - Nhóm tiêu chí (TC)
        // =============================================
        Schema::create('bo_tieu_chi', function (Blueprint $table) {
            $table->id();
            $table->string('ma_btc', 20)->unique();
            $table->string('ten_btc', 200);
            $table->text('mo_ta')->nullable();
            $table->integer('thu_tu')->default(0);
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // TIEU_CHI - Tiêu chí chi tiết
        // =============================================
        Schema::create('tieu_chi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bo_tc_id')->constrained('bo_tieu_chi')->cascadeOnDelete();
            $table->string('ma_tc', 30)->unique();
            $table->string('ten_tc', 300);
            $table->text('mo_ta')->nullable();
            $table->enum('loai', ['Tu đánh giá', 'Minh chứng'])->default('Tu đánh giá');
            $table->integer('thu_tu')->default(0);
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });

        // =============================================
        // DIEM_TOI_DA - Điểm tối đa theo học kỳ (MAX)
        // =============================================
        Schema::create('diem_toi_da', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tc_id')->constrained('tieu_chi')->cascadeOnDelete();
            $table->decimal('diem_max', 5, 2)->default(0);
            $table->string('hoc_ky', 20);   // HK1_2024
            $table->date('ap_dung_tu')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->unique(['tc_id', 'hoc_ky']);
        });

        // =============================================
        // QUY_TAC_TINH_DIEM - Thang điểm xếp loại (QT)
        // =============================================
        Schema::create('quy_tac_tinh_diem', function (Blueprint $table) {
            $table->id();
            $table->string('ten_qt', 200);
            $table->text('mo_ta')->nullable();
            $table->decimal('tong_diem_max', 5, 2)->default(100);
            // Ngưỡng xếp loại (điểm >= mức này thì đạt loại đó)
            $table->decimal('nguong_xuat_sac', 5, 2)->default(90);
            $table->decimal('nguong_tot', 5, 2)->default(80);
            $table->decimal('nguong_kha', 5, 2)->default(65);
            $table->decimal('nguong_tb', 5, 2)->default(50);
            // < nguong_tb => Yếu/Kém
            $table->date('ap_dung_tu')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quy_tac_tinh_diem');
        Schema::dropIfExists('diem_toi_da');
        Schema::dropIfExists('tieu_chi');
        Schema::dropIfExists('bo_tieu_chi');
    }
};
