<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // THONG_BAO - Thông báo (TB)
        // =============================================
        Schema::create('thong_bao', function (Blueprint $table) {
            $table->id();
            $table->string('tieu_de', 300);
            $table->text('noi_dung');
            $table->enum('loai', ['Hệ thống', 'Đợt đánh giá', 'CLB', 'Sự kiện', 'Khác'])
                ->default('Hệ thống');
            // Đối tượng nhận
            $table->enum('doi_tuong_nhan', ['Tất cả', 'Khoa', 'Lớp', 'Role'])
                ->default('Tất cả');
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->foreignId('lop_id')->nullable()->constrained('lop')->nullOnDelete();
            $table->string('role_nhan', 20)->nullable(); // SV / CV / CTSV
            $table->foreignId('gui_boi')->constrained('users');
            $table->timestamps();
        });

        // =============================================
        // THONG_BAO_DA_DOC - Trạng thái đọc TB
        // =============================================
        Schema::create('thong_bao_da_doc', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tb_id')->constrained('thong_bao')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('doc_luc')->useCurrent();

            $table->unique(['tb_id', 'user_id']);
        });

        // =============================================
        // NHAT_KY_HE_THONG - Nhật ký hệ thống (LOG)
        // =============================================
        Schema::create('nhat_ky_he_thong', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('hanh_dong', 100);       // CREATE, UPDATE, DELETE, LOGIN, LOGOUT
            $table->string('module', 50)->nullable(); // SV, DOT, CLB ...
            $table->string('doi_tuong', 100)->nullable(); // tên bảng
            $table->unsignedBigInteger('doi_tuong_id')->nullable();
            $table->text('mo_ta')->nullable();
            $table->json('du_lieu_cu')->nullable();  // dữ liệu trước khi sửa
            $table->json('du_lieu_moi')->nullable(); // dữ liệu sau khi sửa
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id');
            $table->index('created_at');
            $table->index(['doi_tuong', 'doi_tuong_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nhat_ky_he_thong');
        Schema::dropIfExists('thong_bao_da_doc');
        Schema::dropIfExists('thong_bao');
    }
};
