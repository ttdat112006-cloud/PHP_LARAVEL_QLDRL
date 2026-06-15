<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HoSoNguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $users = DB::table('users')->pluck('id', 'username');
        $khoaIds = DB::table('khoa')->pluck('id', 'ma_khoa');
        $lopIds = DB::table('lop')->pluck('id', 'ma_lop');
        $khIds = DB::table('khoa_hoc')->pluck('id', 'ma_kh');

        // ── CÁN BỘ CTSV ────────────────────────────────────────
        DB::table('can_bo_ctsv')->insert([
            [
                'user_id' => $users['ctsv01'],
                'ma_cb' => 'CB001',
                'ho_ten' => 'Nguyễn Thị Lan',
                'chuc_vu' => 'Chuyên viên CTSV',
                'so_dien_thoai' => '0901000001',
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'user_id' => $users['ctsv02'],
                'ma_cb' => 'CB002',
                'ho_ten' => 'Trần Văn Minh',
                'chuc_vu' => 'Phó phòng CTSV',
                'so_dien_thoai' => '0901000002',
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // ── CỐ VẤN HỌC TẬP ─────────────────────────────────────
        DB::table('co_van_hoc_tap')->insert([
            [
                'user_id' => $users['cv01'],
                'ma_cv' => 'CV001',
                'ho_ten' => 'TS. Phạm Văn An',
                'chuc_danh' => 'Tiến sĩ',
                'khoa_id' => $khoaIds['CNTT'],
                'so_dien_thoai' => '0902000001',
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'user_id' => $users['cv02'],
                'ma_cv' => 'CV002',
                'ho_ten' => 'ThS. Lê Thị Bình',
                'chuc_danh' => 'Thạc sĩ',
                'khoa_id' => $khoaIds['CNTT'],
                'so_dien_thoai' => '0902000002',
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'user_id' => $users['cv03'],
                'ma_cv' => 'CV003',
                'ho_ten' => 'TS. Hoàng Văn Cường',
                'chuc_danh' => 'Tiến sĩ',
                'khoa_id' => $khoaIds['DTVT'],
                'so_dien_thoai' => '0902000003',
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // ── SINH VIÊN ───────────────────────────────────────────
        $svData = [
            [
                'username' => '22110001', 'ma_sv' => '22110001',
                'ho_ten' => 'Nguyễn Văn Hùng',
                'gioi_tinh' => 'Nam',  'ngay_sinh' => '2004-03-15',
                'lop' => '22110CNTT1', 'khoa' => 'CNTT', 'kh' => 'K2022',
                'sdt' => '0903000001',
            ],
            [
                'username' => '22110002', 'ma_sv' => '22110002',
                'ho_ten' => 'Trần Thị Mai',
                'gioi_tinh' => 'Nữ',   'ngay_sinh' => '2004-07-22',
                'lop' => '22110CNTT1', 'khoa' => 'CNTT', 'kh' => 'K2022',
                'sdt' => '0903000002',
            ],
            [
                'username' => '22110003', 'ma_sv' => '22110003',
                'ho_ten' => 'Lê Hoàng Nam',
                'gioi_tinh' => 'Nam',  'ngay_sinh' => '2004-01-10',
                'lop' => '22110CNTT2', 'khoa' => 'CNTT', 'kh' => 'K2022',
                'sdt' => '0903000003',
            ],
            [
                'username' => '22110004', 'ma_sv' => '22110004',
                'ho_ten' => 'Phạm Thị Thu',
                'gioi_tinh' => 'Nữ',   'ngay_sinh' => '2004-11-05',
                'lop' => '22110DTVT1', 'khoa' => 'DTVT', 'kh' => 'K2022',
                'sdt' => '0903000004',
            ],
            [
                'username' => '22110005', 'ma_sv' => '22110005',
                'ho_ten' => 'Võ Minh Khoa',
                'gioi_tinh' => 'Nam',  'ngay_sinh' => '2004-09-18',
                'lop' => '22110DTVT1', 'khoa' => 'DTVT', 'kh' => 'K2022',
                'sdt' => '0903000005',
            ],
        ];

        foreach ($svData as $sv) {
            DB::table('sinh_vien')->insert([
                'user_id' => $users[$sv['username']],
                'ma_sv' => $sv['ma_sv'],
                'ho_ten' => $sv['ho_ten'],
                'gioi_tinh' => $sv['gioi_tinh'],
                'ngay_sinh' => $sv['ngay_sinh'],
                'so_dien_thoai' => $sv['sdt'],
                'lop_id' => $lopIds[$sv['lop']],
                'khoa_id' => $khoaIds[$sv['khoa']],
                'khoa_hoc_id' => $khIds[$sv['kh']],
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ── PHÂN CÔNG CỐ VẤN ───────────────────────────────────
        $cvIds = DB::table('co_van_hoc_tap')->pluck('id', 'ma_cv');

        DB::table('phan_cong_co_van')->insert([
            ['co_van_id' => $cvIds['CV001'], 'lop_id' => $lopIds['22110CNTT1'], 'hoc_ky' => 'HK1_2024', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['co_van_id' => $cvIds['CV001'], 'lop_id' => $lopIds['22110CNTT1'], 'hoc_ky' => 'HK2_2024', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['co_van_id' => $cvIds['CV002'], 'lop_id' => $lopIds['22110CNTT2'], 'hoc_ky' => 'HK1_2024', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['co_van_id' => $cvIds['CV003'], 'lop_id' => $lopIds['22110DTVT1'], 'hoc_ky' => 'HK1_2024', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
