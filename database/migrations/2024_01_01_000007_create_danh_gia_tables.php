<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // PHIEU_DANH_GIA - Phiếu RL của sinh viên
        // Luồng: Chưa nộp → Đã nộp → CV duyệt → CTSV duyệt → Đã khóa
        // =============================================
        Schema::create('phieu_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dot_id')->constrained('dot_danh_gia');
            $table->foreignId('sv_id')->constrained('sinh_vien');
            // Điểm từng bước
            $table->decimal('tong_diem_sv', 5, 2)->nullable(); // SV tự chấm
            $table->decimal('tong_diem_cv', 5, 2)->nullable(); // CV chấm
            $table->decimal('tong_diem_cuoi', 5, 2)->nullable(); // Điểm chốt cuối
            $table->enum('xep_loai', ['Xuất sắc', 'Tốt', 'Khá', 'Trung bình', 'Yếu', 'Kém'])->nullable();
            // Trạng thái luồng duyệt
            $table->enum('trang_thai', [
                'Chưa nộp',
                'Đã nộp',
                'CV đã duyệt',
                'CTSV đã duyệt',
                'Đã khóa',
            ])->default('Chưa nộp');
            // Mốc thời gian
            $table->timestamp('ngay_nop')->nullable();
            $table->timestamp('ngay_cv_duyet')->nullable();
            $table->timestamp('ngay_ctsv_duyet')->nullable();
            // Người duyệt
            $table->foreignId('cv_duyet_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ctsv_duyet_boi')->nullable()->constrained('users')->nullOnDelete();
            // Ghi chú từng bước
            $table->text('ghi_chu_sv')->nullable();
            $table->text('ghi_chu_cv')->nullable();
            $table->text('ghi_chu_ctsv')->nullable();
            $table->timestamps();

            $table->unique(['dot_id', 'sv_id']);
            $table->index('trang_thai');
            $table->index('sv_id');
        });

        // =============================================
        // CHI_TIET_DANH_GIA - Điểm từng tiêu chí
        // =============================================
        Schema::create('chi_tiet_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phieu_id')->constrained('phieu_danh_gia')->cascadeOnDelete();
            $table->foreignId('tc_id')->constrained('tieu_chi');
            $table->decimal('diem_sv', 5, 2)->nullable(); // SV tự chấm
            $table->decimal('diem_cv', 5, 2)->nullable(); // CV chấm
            $table->decimal('diem_cuoi', 5, 2)->nullable(); // Điểm chốt
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->unique(['phieu_id', 'tc_id']);
        });

        // =============================================
        // MINH_CHUNG - File minh chứng (MC)
        // =============================================
        Schema::create('minh_chung', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phieu_id')->constrained('phieu_danh_gia')->cascadeOnDelete();
            $table->foreignId('tc_id')->constrained('tieu_chi');
            $table->string('ten_file', 300);
            $table->string('duong_dan', 500);   // storage path
            $table->string('loai_file', 50)->nullable(); // image/pdf/doc
            $table->unsignedBigInteger('kich_thuoc')->nullable(); // bytes
            $table->text('mo_ta')->nullable();
            $table->enum('trang_thai', ['Chờ duyệt', 'Hợp lệ', 'Không hợp lệ'])->default('Chờ duyệt');
            $table->foreignId('duyet_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ngay_duyet')->nullable();
            $table->text('ghi_chu_duyet')->nullable();
            $table->timestamps();

            $table->index(['phieu_id', 'tc_id']);
        });

        // =============================================
        // KHIEU_NAI - Quản lý khiếu nại (KN)
        // =============================================
        Schema::create('khieu_nai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phieu_id')->constrained('phieu_danh_gia')->cascadeOnDelete();
            $table->foreignId('sv_id')->constrained('sinh_vien');
            $table->foreignId('tc_id')->nullable()->constrained('tieu_chi')->nullOnDelete(); // NULL = khiếu nại tổng
            $table->text('noi_dung');
            $table->decimal('diem_de_nghi', 5, 2)->nullable(); // Điểm SV muốn đề nghị
            $table->enum('trang_thai', ['Chờ xử lý', 'Đang xử lý', 'Đã giải quyết', 'Từ chối'])
                ->default('Chờ xử lý');
            $table->text('ket_qua_xu_ly')->nullable();
            $table->foreignId('xu_ly_boi')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ngay_xu_ly')->nullable();
            $table->timestamps();

            $table->index('sv_id');
            $table->index('trang_thai');
        });

        // =============================================
        // DUYET_DIEM_CUOI_CUNG - Lịch sử duyệt điểm cuối (DUYET)
        // =============================================
        Schema::create('duyet_diem_cuoi_cung', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phieu_id')->constrained('phieu_danh_gia')->cascadeOnDelete();
            $table->decimal('diem_truoc', 5, 2)->nullable();
            $table->decimal('diem_sau', 5, 2)->nullable();
            $table->string('xep_loai_truoc', 50)->nullable();
            $table->string('xep_loai_sau', 50)->nullable();
            $table->text('ly_do')->nullable();
            $table->foreignId('duyet_boi')->constrained('users');
            $table->timestamps();
        });

        // =============================================
        // KHOA_KET_QUA - Khóa kết quả (KQ)
        // =============================================
        Schema::create('khoa_ket_qua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dot_id')->constrained('dot_danh_gia')->cascadeOnDelete();
            $table->enum('doi_tuong', ['Tất cả', 'Khoa', 'Lớp'])->default('Tất cả');
            $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
            $table->foreignId('lop_id')->nullable()->constrained('lop')->nullOnDelete();
            $table->text('ghi_chu')->nullable();
            $table->foreignId('khoa_boi')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khoa_ket_qua');
        Schema::dropIfExists('duyet_diem_cuoi_cung');
        Schema::dropIfExists('khieu_nai');
        Schema::dropIfExists('minh_chung');
        Schema::dropIfExists('chi_tiet_danh_gia');
        Schema::dropIfExists('phieu_danh_gia');
    }
};
