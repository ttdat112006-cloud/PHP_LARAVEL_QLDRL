<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoCauDaoTaoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // ── KHOA ───────────────────────────────────────────────
        $khoa = [
            ['ma_khoa' => 'CNTT',  'ten_khoa' => 'Khoa Công nghệ Thông tin',       'mo_ta' => null],
            ['ma_khoa' => 'DTVT',  'ten_khoa' => 'Khoa Điện tử Viễn thông',        'mo_ta' => null],
            ['ma_khoa' => 'CK',    'ten_khoa' => 'Khoa Cơ khí',                    'mo_ta' => null],
            ['ma_khoa' => 'DHBK',  'ten_khoa' => 'Khoa Điện – Điện tử',            'mo_ta' => null],
            ['ma_khoa' => 'KT',    'ten_khoa' => 'Khoa Kinh tế',                   'mo_ta' => null],
        ];
        DB::table('khoa')->insert(array_map(fn ($k) => array_merge($k, [
            'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]), $khoa));

        // ── KHÓA HỌC ────────────────────────────────────────────
        $khoaHoc = [
            ['ma_kh' => 'K2021', 'ten_kh' => 'Khóa 2021–2025', 'nam_bat_dau' => 2021, 'nam_ket_thuc' => 2025],
            ['ma_kh' => 'K2022', 'ten_kh' => 'Khóa 2022–2026', 'nam_bat_dau' => 2022, 'nam_ket_thuc' => 2026],
            ['ma_kh' => 'K2023', 'ten_kh' => 'Khóa 2023–2027', 'nam_bat_dau' => 2023, 'nam_ket_thuc' => 2027],
        ];
        DB::table('khoa_hoc')->insert(array_map(fn ($k) => array_merge($k, [
            'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]), $khoaHoc));

        // ── LỚP ─────────────────────────────────────────────────
        $khoaIds = DB::table('khoa')->pluck('id', 'ma_khoa');
        $khoaHocIds = DB::table('khoa_hoc')->pluck('id', 'ma_kh');

        $lop = [
            ['ma_lop' => '22110CNTT1', 'ten_lop' => 'Lớp CNTT1 – K2022', 'ma_khoa' => 'CNTT', 'ma_kh' => 'K2022'],
            ['ma_lop' => '22110CNTT2', 'ten_lop' => 'Lớp CNTT2 – K2022', 'ma_khoa' => 'CNTT', 'ma_kh' => 'K2022'],
            ['ma_lop' => '22110DTVT1', 'ten_lop' => 'Lớp DTVT1 – K2022', 'ma_khoa' => 'DTVT', 'ma_kh' => 'K2022'],
            ['ma_lop' => '21110CNTT1', 'ten_lop' => 'Lớp CNTT1 – K2021', 'ma_khoa' => 'CNTT', 'ma_kh' => 'K2021'],
            ['ma_lop' => '23110CK1',   'ten_lop' => 'Lớp CK1 – K2023',   'ma_khoa' => 'CK',   'ma_kh' => 'K2023'],
        ];

        DB::table('lop')->insert(array_map(fn ($l) => [
            'ma_lop' => $l['ma_lop'],
            'ten_lop' => $l['ten_lop'],
            'khoa_id' => $khoaIds[$l['ma_khoa']],
            'khoa_hoc_id' => $khoaHocIds[$l['ma_kh']],
            'trang_thai' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ], $lop));
    }
}
