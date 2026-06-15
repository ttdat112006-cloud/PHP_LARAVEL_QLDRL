<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Nền tảng trước
            RolePermissionSeeder::class,
            UserSeeder::class,

            // 2. Cơ cấu đào tạo
            CoCauDaoTaoSeeder::class,

            // 3. Hồ sơ người dùng
            HoSoNguoiDungSeeder::class,

            // 4. CLB & Sự kiện
            CLBSeeder::class,

            // 5. Tiêu chí điểm rèn luyện
            TieuChiSeeder::class,

            // 6. Đợt đánh giá & phiếu mẫu
            DotDanhGiaSeeder::class,
        ]);
    }
}
