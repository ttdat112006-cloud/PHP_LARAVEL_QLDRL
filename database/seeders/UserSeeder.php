<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = DB::table('roles')->pluck('id', 'ma_role');

        $users = [
            // ── Admin ──────────────────────────────
            [
                'username' => 'admin',
                'email' => 'admin@hcmute.edu.vn',
                'password' => Hash::make('Admin@123'),
                'ho_ten' => 'Quản Trị Viên',
                'role_id' => $roles['ADMIN'],
                'trang_thai' => true,
            ],

            // ── Cán bộ CTSV ────────────────────────
            [
                'username' => 'ctsv01',
                'email' => 'ctsv01@hcmute.edu.vn',
                'password' => Hash::make('Ctsv@123'),
                'ho_ten' => 'Nguyễn Thị Lan',
                'role_id' => $roles['CTSV'],
                'trang_thai' => true,
            ],
            [
                'username' => 'ctsv02',
                'email' => 'ctsv02@hcmute.edu.vn',
                'password' => Hash::make('Ctsv@123'),
                'ho_ten' => 'Trần Văn Minh',
                'role_id' => $roles['CTSV'],
                'trang_thai' => true,
            ],

            // ── Cố vấn học tập ─────────────────────
            [
                'username' => 'cv01',
                'email' => 'cv01@hcmute.edu.vn',
                'password' => Hash::make('Covan@123'),
                'ho_ten' => 'TS. Phạm Văn An',
                'role_id' => $roles['CV'],
                'trang_thai' => true,
            ],
            [
                'username' => 'cv02',
                'email' => 'cv02@hcmute.edu.vn',
                'password' => Hash::make('Covan@123'),
                'ho_ten' => 'ThS. Lê Thị Bình',
                'role_id' => $roles['CV'],
                'trang_thai' => true,
            ],
            [
                'username' => 'cv03',
                'email' => 'cv03@hcmute.edu.vn',
                'password' => Hash::make('Covan@123'),
                'ho_ten' => 'TS. Hoàng Văn Cường',
                'role_id' => $roles['CV'],
                'trang_thai' => true,
            ],

            // ── Sinh viên ──────────────────────────
            [
                'username' => '22110001',
                'email' => '22110001@student.hcmute.edu.vn',
                'password' => Hash::make('Sinhvien@123'),
                'ho_ten' => 'Nguyễn Văn Hùng',
                'role_id' => $roles['SV'],
                'trang_thai' => true,
            ],
            [
                'username' => '22110002',
                'email' => '22110002@student.hcmute.edu.vn',
                'password' => Hash::make('Sinhvien@123'),
                'ho_ten' => 'Trần Thị Mai',
                'role_id' => $roles['SV'],
                'trang_thai' => true,
            ],
            [
                'username' => '22110003',
                'email' => '22110003@student.hcmute.edu.vn',
                'password' => Hash::make('Sinhvien@123'),
                'ho_ten' => 'Lê Hoàng Nam',
                'role_id' => $roles['SV'],
                'trang_thai' => true,
            ],
            [
                'username' => '22110004',
                'email' => '22110004@student.hcmute.edu.vn',
                'password' => Hash::make('Sinhvien@123'),
                'ho_ten' => 'Phạm Thị Thu',
                'role_id' => $roles['SV'],
                'trang_thai' => true,
            ],
            [
                'username' => '22110005',
                'email' => '22110005@student.hcmute.edu.vn',
                'password' => Hash::make('Sinhvien@123'),
                'ho_ten' => 'Võ Minh Khoa',
                'role_id' => $roles['SV'],
                'trang_thai' => true,
            ],
        ];

        $now = now();
        DB::table('users')->insert(array_map(fn ($u) => array_merge($u, [
            'created_at' => $now,
            'updated_at' => $now,
        ]), $users));
    }
}
