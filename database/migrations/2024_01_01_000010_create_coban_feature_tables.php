<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('nam_hoc')) {
            Schema::create('nam_hoc', function (Blueprint $table) {
                $table->id();
                $table->string('ma_nam_hoc', 20)->unique();
                $table->string('ten_nam_hoc', 100);
                $table->year('nam_bat_dau');
                $table->year('nam_ket_thuc');
                $table->boolean('trang_thai')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('hoc_ky')) {
            Schema::create('hoc_ky', function (Blueprint $table) {
                $table->id();
                $table->foreignId('nam_hoc_id')->constrained('nam_hoc')->cascadeOnDelete();
                $table->string('ma_hoc_ky', 30)->unique();
                $table->string('ten_hoc_ky', 100);
                $table->unsignedTinyInteger('thu_tu');
                $table->date('ngay_bat_dau')->nullable();
                $table->date('ngay_ket_thuc')->nullable();
                $table->boolean('trang_thai')->default(true);
                $table->timestamps();

                $table->unique(['nam_hoc_id', 'thu_tu']);
            });
        }

        if (Schema::hasTable('dot_danh_gia') && ! Schema::hasColumn('dot_danh_gia', 'hoc_ky_id')) {
            Schema::table('dot_danh_gia', function (Blueprint $table) {
                $table->foreignId('hoc_ky_id')->nullable()->after('ten_dot')->constrained('hoc_ky')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('import_sinh_vien')) {
            Schema::create('import_sinh_vien', function (Blueprint $table) {
                $table->id();
                $table->string('ten_file', 255);
                $table->string('duong_dan_file', 500)->nullable();
                $table->unsignedInteger('tong_dong')->default(0);
                $table->unsignedInteger('so_dong_thanh_cong')->default(0);
                $table->unsignedInteger('so_dong_loi')->default(0);
                $table->enum('trang_thai', ['Dang xu ly', 'Thanh cong', 'Co loi', 'That bai'])->default('Dang xu ly');
                $table->foreignId('import_boi')->constrained('users');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('import_sinh_vien_chi_tiet')) {
            Schema::create('import_sinh_vien_chi_tiet', function (Blueprint $table) {
                $table->id();
                $table->foreignId('import_id')->constrained('import_sinh_vien')->cascadeOnDelete();
                $table->string('ma_sv', 20)->nullable();
                $table->string('ho_ten', 150)->nullable();
                $table->string('email', 150)->nullable();
                $table->string('so_dien_thoai', 20)->nullable();
                $table->string('gioi_tinh', 20)->nullable();
                $table->date('ngay_sinh')->nullable();
                $table->string('ma_lop', 20)->nullable();
                $table->string('ten_lop', 100)->nullable();
                $table->string('ma_khoa', 20)->nullable();
                $table->string('ten_khoa', 150)->nullable();
                $table->enum('trang_thai', ['Hop le', 'Loi', 'Da import'])->default('Hop le');
                $table->text('loi')->nullable();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('sinh_vien_id')->nullable()->constrained('sinh_vien')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('bao_cao_xuat_file')) {
            Schema::create('bao_cao_xuat_file', function (Blueprint $table) {
                $table->id();
                $table->string('loai_bao_cao', 100);
                $table->enum('dinh_dang', ['Excel', 'PDF', 'CSV'])->default('CSV');
                $table->foreignId('dot_id')->nullable()->constrained('dot_danh_gia')->nullOnDelete();
                $table->foreignId('hoc_ky_id')->nullable()->constrained('hoc_ky')->nullOnDelete();
                $table->foreignId('khoa_id')->nullable()->constrained('khoa')->nullOnDelete();
                $table->foreignId('lop_id')->nullable()->constrained('lop')->nullOnDelete();
                $table->foreignId('sv_id')->nullable()->constrained('sinh_vien')->nullOnDelete();
                $table->string('ten_file', 255)->nullable();
                $table->string('duong_dan_file', 500)->nullable();
                $table->foreignId('xuat_boi')->constrained('users');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('thong_bao')) {
            Schema::table('thong_bao', function (Blueprint $table) {
                if (! Schema::hasColumn('thong_bao', 'dot_id')) {
                    $table->foreignId('dot_id')->nullable()->after('loai')->constrained('dot_danh_gia')->nullOnDelete();
                }
                if (! Schema::hasColumn('thong_bao', 'phieu_id')) {
                    $table->foreignId('phieu_id')->nullable()->after('dot_id')->constrained('phieu_danh_gia')->nullOnDelete();
                }
                if (! Schema::hasColumn('thong_bao', 'khieu_nai_id')) {
                    $table->foreignId('khieu_nai_id')->nullable()->after('phieu_id')->constrained('khieu_nai')->nullOnDelete();
                }
                if (! Schema::hasColumn('thong_bao', 'muc_do')) {
                    $table->enum('muc_do', ['Thuong', 'Quan trong', 'Khan cap'])->default('Thuong')->after('noi_dung');
                }
                if (! Schema::hasColumn('thong_bao', 'ngay_gui')) {
                    $table->timestamp('ngay_gui')->nullable()->after('gui_boi');
                }
                if (! Schema::hasColumn('thong_bao', 'tu_dong')) {
                    $table->boolean('tu_dong')->default(false)->after('ngay_gui');
                }
            });
        }

        if (Schema::hasTable('minh_chung')) {
            Schema::table('minh_chung', function (Blueprint $table) {
                if (! Schema::hasColumn('minh_chung', 'ten_goc')) {
                    $table->string('ten_goc', 255)->nullable()->after('ten_file');
                }
                if (! Schema::hasColumn('minh_chung', 'mime_type')) {
                    $table->string('mime_type', 100)->nullable()->after('loai_file');
                }
                if (! Schema::hasColumn('minh_chung', 'url_xem_truoc')) {
                    $table->string('url_xem_truoc', 500)->nullable()->after('duong_dan');
                }
                if (! Schema::hasColumn('minh_chung', 'ly_do_tu_choi')) {
                    $table->text('ly_do_tu_choi')->nullable()->after('ghi_chu_duyet');
                }
                if (! Schema::hasColumn('minh_chung', 'uploaded_by')) {
                    $table->foreignId('uploaded_by')->nullable()->after('ly_do_tu_choi')->constrained('users')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bao_cao_xuat_file');
        Schema::dropIfExists('import_sinh_vien_chi_tiet');
        Schema::dropIfExists('import_sinh_vien');
        Schema::dropIfExists('hoc_ky');
        Schema::dropIfExists('nam_hoc');
    }
};
