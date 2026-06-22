<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('phieu_danh_gia', function (Blueprint $table) {
            $table->text('ly_do_tra_ve')->nullable()->after('ly_do_mo_khoa');
            $table->dateTime('han_bo_sung_phieu')->nullable()->after('ly_do_tra_ve');
            $table->foreignId('tra_ve_boi')->nullable()->after('han_bo_sung_phieu')->constrained('users')->nullOnDelete();
            $table->dateTime('tra_ve_luc')->nullable()->after('tra_ve_boi');
        });

        Schema::table('su_kien', function (Blueprint $table) {
            $table->foreignId('dot_id')->nullable()->after('khoa_id')->constrained('dot_danh_gia')->nullOnDelete();
        });

        Schema::table('chi_tiet_danh_gia', function (Blueprint $table) {
            $table->decimal('diem_su_kien', 5, 2)->default(0)->after('diem_sv');
        });
    }

    public function down(): void
    {
        Schema::table('chi_tiet_danh_gia', function (Blueprint $table) {
            $table->dropColumn('diem_su_kien');
        });

        Schema::table('su_kien', function (Blueprint $table) {
            $table->dropForeign(['dot_id']);
            $table->dropColumn('dot_id');
        });

        Schema::table('phieu_danh_gia', function (Blueprint $table) {
            $table->dropForeign(['tra_ve_boi']);
            $table->dropColumn([
                'ly_do_tra_ve',
                'han_bo_sung_phieu',
                'tra_ve_boi',
                'tra_ve_luc',
            ]);
        });
    }
};
