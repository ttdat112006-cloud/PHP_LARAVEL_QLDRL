<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('minh_chung', function (Blueprint $table) {
            $table->string('trang_thai_xu_ly', 50)->default('Chờ duyệt')->after('trang_thai');
            $table->dateTime('han_bo_sung')->nullable()->after('ly_do_tu_choi');
            $table->unsignedInteger('so_lan_bo_sung')->default(0)->after('han_bo_sung');
            $table->dateTime('ngay_nop_lai')->nullable()->after('so_lan_bo_sung');

            $table->index('trang_thai_xu_ly');
        });

        DB::table('minh_chung')->update([
            'trang_thai_xu_ly' => DB::raw('trang_thai'),
        ]);

        Schema::table('khieu_nai', function (Blueprint $table) {
            $table->foreignId('nguoi_phu_trach_id')->nullable()->after('trang_thai')->constrained('users')->nullOnDelete();
            $table->string('muc_do', 20)->default('Bình thường')->after('nguoi_phu_trach_id');
            $table->dateTime('han_xu_ly')->nullable()->after('muc_do');
            $table->dateTime('ngay_tiep_nhan')->nullable()->after('han_xu_ly');

            $table->index(['nguoi_phu_trach_id', 'trang_thai']);
            $table->index('han_xu_ly');
        });
    }

    public function down(): void
    {
        Schema::table('khieu_nai', function (Blueprint $table) {
            $table->dropForeign(['nguoi_phu_trach_id']);
            $table->dropIndex(['nguoi_phu_trach_id', 'trang_thai']);
            $table->dropIndex(['han_xu_ly']);
            $table->dropColumn([
                'nguoi_phu_trach_id',
                'muc_do',
                'han_xu_ly',
                'ngay_tiep_nhan',
            ]);
        });

        Schema::table('minh_chung', function (Blueprint $table) {
            $table->dropIndex(['trang_thai_xu_ly']);
            $table->dropColumn([
                'trang_thai_xu_ly',
                'han_bo_sung',
                'so_lan_bo_sung',
                'ngay_nop_lai',
            ]);
        });
    }
};
