<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $vaiTros = [
            ['ma_vai_tro' => 'admin_he_thong', 'ten_vai_tro' => 'Admin he thong', 'mo_ta' => 'Quan tri ky thuat toan he thong'],
            ['ma_vai_tro' => 'phong_ctsv', 'ten_vai_tro' => 'Phong cong tac sinh vien', 'mo_ta' => 'Quan ly ky danh gia, tieu chi, tong duyet diem'],
            ['ma_vai_tro' => 'nhan_vien_khoa', 'ten_vai_tro' => 'Nhan vien khoa', 'mo_ta' => 'Quan ly su kien va ho tro duyet theo khoa'],
            ['ma_vai_tro' => 'giang_vien', 'ten_vai_tro' => 'Giang vien', 'mo_ta' => 'Nhan su giang day'],
            ['ma_vai_tro' => 'co_van_hoc_tap', 'ten_vai_tro' => 'Co van hoc tap', 'mo_ta' => 'Duyet diem ren luyen cap co van'],
            ['ma_vai_tro' => 'sinh_vien', 'ten_vai_tro' => 'Sinh vien', 'mo_ta' => 'Xem tieu chi, tu danh gia, gui minh chung'],
            ['ma_vai_tro' => 'ban_can_su_lop', 'ten_vai_tro' => 'Ban can su lop', 'mo_ta' => 'Duyet cap lop cho sinh vien trong lop'],
            ['ma_vai_tro' => 'don_vi_to_chuc', 'ten_vai_tro' => 'Don vi to chuc', 'mo_ta' => 'Tao su kien, tao QR, duyet diem danh'],
        ];

        foreach ($vaiTros as $vaiTro) {
            DB::table('vai_tro')->updateOrInsert(
                ['ma_vai_tro' => $vaiTro['ma_vai_tro']],
                $vaiTro,
            );
        }

        $heDaoTaos = [
            ['ma_he' => 'cao_dang', 'ten_he' => 'Cao dang', 'mo_ta' => null],
            ['ma_he' => 'lien_thong', 'ten_he' => 'Lien thong', 'mo_ta' => null],
            ['ma_he' => 'chinh_quy', 'ten_he' => 'Chinh quy', 'mo_ta' => null],
            ['ma_he' => 'tu_xa', 'ten_he' => 'Tu xa', 'mo_ta' => null],
        ];

        foreach ($heDaoTaos as $heDaoTao) {
            DB::table('he_dao_tao')->updateOrInsert(
                ['ma_he' => $heDaoTao['ma_he']],
                $heDaoTao,
            );
        }

        $this->call([
            ConductCriteriaSeeder::class,
            UserAndOrgSeeder::class,
        ]);
    }
}
