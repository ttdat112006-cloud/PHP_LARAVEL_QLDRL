<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CLBSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $khoaIds = DB::table('khoa')->pluck('id', 'ma_khoa');
        $svIds = DB::table('sinh_vien')->pluck('id', 'ma_sv');
        $adminId = DB::table('users')->where('username', 'admin')->value('id');

        // ── DANH SÁCH CLB ───────────────────────────────────────
        DB::table('cau_lac_bo')->insert([
            [
                'ma_clb' => 'CLB-CNTT',
                'ten_clb' => 'CLB Lập trình HCMUTE',
                'mo_ta' => 'CLB dành cho sinh viên yêu thích lập trình và công nghệ',
                'ngay_thanh_lap' => '2018-09-01',
                'khoa_id' => $khoaIds['CNTT'],
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'ma_clb' => 'CLB-TDTT',
                'ten_clb' => 'CLB Thể dục Thể thao',
                'mo_ta' => 'CLB hoạt động thể thao toàn trường',
                'ngay_thanh_lap' => '2015-03-15',
                'khoa_id' => null,
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'ma_clb' => 'CLB-VN',
                'ten_clb' => 'CLB Văn nghệ HCMUTE',
                'mo_ta' => 'CLB văn nghệ, âm nhạc, múa, hát',
                'ngay_thanh_lap' => '2016-10-20',
                'khoa_id' => null,
                'trang_thai' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $clbIds = DB::table('cau_lac_bo')->pluck('id', 'ma_clb');

        // ── THÀNH VIÊN CLB ──────────────────────────────────────
        DB::table('thanh_vien_clb')->insert([
            // CLB Lập trình
            ['clb_id' => $clbIds['CLB-CNTT'], 'sv_id' => $svIds['22110001'], 'vai_tro' => 'Chủ nhiệm',   'ngay_tham_gia' => '2022-10-01', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['clb_id' => $clbIds['CLB-CNTT'], 'sv_id' => $svIds['22110002'], 'vai_tro' => 'Thành viên',  'ngay_tham_gia' => '2022-10-01', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['clb_id' => $clbIds['CLB-CNTT'], 'sv_id' => $svIds['22110003'], 'vai_tro' => 'Ban chấp hành', 'ngay_tham_gia' => '2022-10-01', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            // CLB Thể thao
            ['clb_id' => $clbIds['CLB-TDTT'], 'sv_id' => $svIds['22110004'], 'vai_tro' => 'Thành viên',  'ngay_tham_gia' => '2022-11-01', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['clb_id' => $clbIds['CLB-TDTT'], 'sv_id' => $svIds['22110005'], 'vai_tro' => 'Thành viên',  'ngay_tham_gia' => '2022-11-01', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ── CHỈ ĐỊNH CHỦ NHIỆM ─────────────────────────────────
        DB::table('chi_dinh_chu_nhiem')->insert([
            [
                'clb_id' => $clbIds['CLB-CNTT'],
                'sv_id' => $svIds['22110001'],
                'tu_ngay' => '2022-10-01',
                'den_ngay' => null,
                'so_quyet_dinh' => 'QD-CLB-01/2022',
                'created_by' => $adminId,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // ── SỰ KIỆN ─────────────────────────────────────────────
        DB::table('su_kien')->insert([
            [
                'ma_sk' => 'SK-2024-001',
                'ten_sk' => 'Hackathon HCMUTE 2024',
                'mo_ta' => 'Cuộc thi lập trình 24 giờ dành cho sinh viên toàn trường',
                'ngay_to_chuc' => '2024-04-20 08:00:00',
                'dia_diem' => 'Hội trường A, HCMUTE',
                'so_luong_tham_gia' => 200,
                'clb_id' => $clbIds['CLB-CNTT'],
                'khoa_id' => null,
                'trang_thai' => 'Đã kết thúc',
                'created_by' => $adminId,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'ma_sk' => 'SK-2024-002',
                'ten_sk' => 'Giải bóng đá sinh viên HK1 2024',
                'mo_ta' => 'Giải bóng đá giao hữu các lớp',
                'ngay_to_chuc' => '2024-05-15 07:00:00',
                'dia_diem' => 'Sân thể thao HCMUTE',
                'so_luong_tham_gia' => 150,
                'clb_id' => $clbIds['CLB-TDTT'],
                'khoa_id' => null,
                'trang_thai' => 'Đã kết thúc',
                'created_by' => $adminId,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}
