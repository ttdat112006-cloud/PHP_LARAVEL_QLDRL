<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('su_kien', function (Blueprint $table) {
            $table->string('loai_don_vi_tao', 30)->default('CTSV')->after('khoa_id');
            $table->dateTime('mo_dang_ky_luc')->nullable()->after('ngay_to_chuc');
            $table->dateTime('dong_dang_ky_luc')->nullable()->after('mo_dang_ky_luc');
            $table->dateTime('bat_dau_luc')->nullable()->after('dong_dang_ky_luc');
            $table->dateTime('ket_thuc_luc')->nullable()->after('bat_dau_luc');
            $table->string('trang_thai_quy_trinh', 50)->default('Nháp')->after('trang_thai');
            $table->foreignId('nguoi_duyet_id')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->dateTime('ngay_duyet')->nullable()->after('nguoi_duyet_id');
            $table->text('ly_do_tu_choi')->nullable()->after('ngay_duyet');
            $table->foreignId('nguoi_giam_sat_id')->nullable()->after('ly_do_tu_choi')->constrained('users')->nullOnDelete();
            $table->text('ghi_chu_giam_sat')->nullable()->after('nguoi_giam_sat_id');

            $table->index('trang_thai_quy_trinh');
            $table->index(['bat_dau_luc', 'ket_thuc_luc']);
        });

        DB::table('su_kien')->update([
            'bat_dau_luc' => DB::raw('ngay_to_chuc'),
            'ket_thuc_luc' => DB::raw('ngay_to_chuc'),
            'trang_thai_quy_trinh' => 'Đã duyệt',
        ]);

        Schema::create('lich_su_xu_ly_su_kien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sk_id')->constrained('su_kien')->cascadeOnDelete();
            $table->string('hanh_dong', 50);
            $table->string('trang_thai_truoc', 50)->nullable();
            $table->string('trang_thai_sau', 50);
            $table->text('ghi_chu')->nullable();
            $table->foreignId('thuc_hien_boi')->constrained('users');
            $table->timestamps();

            $table->index(['sk_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_xu_ly_su_kien');

        Schema::table('su_kien', function (Blueprint $table) {
            $table->dropForeign(['nguoi_duyet_id']);
            $table->dropForeign(['nguoi_giam_sat_id']);
            $table->dropIndex(['trang_thai_quy_trinh']);
            $table->dropIndex(['bat_dau_luc', 'ket_thuc_luc']);
            $table->dropColumn([
                'loai_don_vi_tao',
                'mo_dang_ky_luc',
                'dong_dang_ky_luc',
                'bat_dau_luc',
                'ket_thuc_luc',
                'trang_thai_quy_trinh',
                'nguoi_duyet_id',
                'ngay_duyet',
                'ly_do_tu_choi',
                'nguoi_giam_sat_id',
                'ghi_chu_giam_sat',
            ]);
        });
    }
};
