<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DotDanhGiaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('username', 'admin')->value('id');
        $ctsvId = DB::table('users')->where('username', 'ctsv01')->value('id');
        $cv01Id = DB::table('users')->where('username', 'cv01')->value('id');
        $qtId = DB::table('quy_tac_tinh_diem')->value('id');
        $svIds = DB::table('sinh_vien')->pluck('id', 'ma_sv');
        $tcIds = DB::table('tieu_chi')->pluck('id', 'ma_tc');

        // ── ĐỢT ĐÁNH GIÁ ────────────────────────────────────────
        DB::table('dot_danh_gia')->insert([
            [
                'ma_dot' => 'DOT-HK1-2024',
                'ten_dot' => 'Đợt đánh giá rèn luyện HK1 năm học 2024-2025',
                'hoc_ky' => 'HK1_2024',
                'nam_hoc' => '2024-2025',
                'quy_tac_id' => $qtId,
                'ngay_bat_dau' => '2024-12-01',
                'ngay_ket_thuc' => '2024-12-31',
                'trang_thai' => 'Đã đóng',
                'mo_ta' => 'Đợt đánh giá HK1 2024-2025',
                'created_by' => $ctsvId,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'ma_dot' => 'DOT-HK2-2024',
                'ten_dot' => 'Đợt đánh giá rèn luyện HK2 năm học 2024-2025',
                'hoc_ky' => 'HK2_2024',
                'nam_hoc' => '2024-2025',
                'quy_tac_id' => $qtId,
                'ngay_bat_dau' => '2025-05-01',
                'ngay_ket_thuc' => '2025-05-31',
                'trang_thai' => 'Đang mở',
                'mo_ta' => 'Đợt đánh giá HK2 2024-2025',
                'created_by' => $ctsvId,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $dotIds = DB::table('dot_danh_gia')->pluck('id', 'ma_dot');

        // ── PHIẾU ĐÁNH GIÁ MẪU (HK1 – đã hoàn tất luồng) ──────
        // SV1: Đã khóa – điểm Xuất sắc
        DB::table('phieu_danh_gia')->insert([
            'dot_id' => $dotIds['DOT-HK1-2024'],
            'sv_id' => $svIds['22110001'],
            'tong_diem_sv' => 93,
            'tong_diem_cv' => 92,
            'tong_diem_cuoi' => 92,
            'xep_loai' => 'Xuất sắc',
            'trang_thai' => 'Đã khóa',
            'ngay_nop' => '2024-12-05 10:00:00',
            'ngay_cv_duyet' => '2024-12-10 14:00:00',
            'ngay_ctsv_duyet' => '2024-12-20 09:00:00',
            'cv_duyet_boi' => $cv01Id,
            'ctsv_duyet_boi' => $ctsvId,
            'ghi_chu_sv' => 'Em đã hoàn thành các hoạt động theo quy định.',
            'ghi_chu_cv' => 'Sinh viên tích cực, đủ minh chứng.',
            'ghi_chu_ctsv' => 'Duyệt.',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // SV2: Đã khóa – điểm Tốt
        DB::table('phieu_danh_gia')->insert([
            'dot_id' => $dotIds['DOT-HK1-2024'],
            'sv_id' => $svIds['22110002'],
            'tong_diem_sv' => 83,
            'tong_diem_cv' => 82,
            'tong_diem_cuoi' => 82,
            'xep_loai' => 'Tốt',
            'trang_thai' => 'Đã khóa',
            'ngay_nop' => '2024-12-06 11:00:00',
            'ngay_cv_duyet' => '2024-12-11 15:00:00',
            'ngay_ctsv_duyet' => '2024-12-20 09:30:00',
            'cv_duyet_boi' => $cv01Id,
            'ctsv_duyet_boi' => $ctsvId,
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // ── PHIẾU HK2 – các trạng thái khác nhau để test ────────
        // SV1: Đã nộp, chờ CV duyệt
        DB::table('phieu_danh_gia')->insert([
            'dot_id' => $dotIds['DOT-HK2-2024'],
            'sv_id' => $svIds['22110001'],
            'tong_diem_sv' => 88,
            'trang_thai' => 'Đã nộp',
            'ngay_nop' => '2025-05-10 09:00:00',
            'ghi_chu_sv' => 'Em đã tham gia đầy đủ các hoạt động.',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // SV2: CV đã duyệt, chờ CTSV
        DB::table('phieu_danh_gia')->insert([
            'dot_id' => $dotIds['DOT-HK2-2024'],
            'sv_id' => $svIds['22110002'],
            'tong_diem_sv' => 75,
            'tong_diem_cv' => 74,
            'trang_thai' => 'CV đã duyệt',
            'ngay_nop' => '2025-05-08 10:00:00',
            'ngay_cv_duyet' => '2025-05-12 16:00:00',
            'cv_duyet_boi' => $cv01Id,
            'ghi_chu_cv' => 'Đã kiểm tra minh chứng, hợp lệ.',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // SV3: Chưa nộp
        DB::table('phieu_danh_gia')->insert([
            'dot_id' => $dotIds['DOT-HK2-2024'],
            'sv_id' => $svIds['22110003'],
            'trang_thai' => 'Chưa nộp',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // ── CHI TIẾT ĐIỂM PHIẾU HK2 SV1 ────────────────────────
        $phieuHK2SV1 = DB::table('phieu_danh_gia')
            ->where('dot_id', $dotIds['DOT-HK2-2024'])
            ->where('sv_id', $svIds['22110001'])
            ->value('id');

        $chiTiet = [
            ['tc_id' => $tcIds['TC1.1'], 'diem_sv' => 13], ['tc_id' => $tcIds['TC1.2'], 'diem_sv' => 4],
            ['tc_id' => $tcIds['TC1.3'], 'diem_sv' => 5],  ['tc_id' => $tcIds['TC1.4'], 'diem_sv' => 3],
            ['tc_id' => $tcIds['TC2.1'], 'diem_sv' => 8],  ['tc_id' => $tcIds['TC2.2'], 'diem_sv' => 7],
            ['tc_id' => $tcIds['TC2.3'], 'diem_sv' => 5],  ['tc_id' => $tcIds['TC2.4'], 'diem_sv' => 4],
            ['tc_id' => $tcIds['TC3.1'], 'diem_sv' => 7],  ['tc_id' => $tcIds['TC3.2'], 'diem_sv' => 6],
            ['tc_id' => $tcIds['TC3.3'], 'diem_sv' => 5],
            ['tc_id' => $tcIds['TC4.1'], 'diem_sv' => 4],  ['tc_id' => $tcIds['TC4.2'], 'diem_sv' => 3],
            ['tc_id' => $tcIds['TC4.3'], 'diem_sv' => 3],
            ['tc_id' => $tcIds['TC5.1'], 'diem_sv' => 5],  ['tc_id' => $tcIds['TC5.2'], 'diem_sv' => 4],
            ['tc_id' => $tcIds['TC5.3'], 'diem_sv' => 3],  ['tc_id' => $tcIds['TC5.4'], 'diem_sv' => 7],
        ];

        DB::table('chi_tiet_danh_gia')->insert(array_map(fn ($c) => [
            'phieu_id' => $phieuHK2SV1,
            'tc_id' => $c['tc_id'],
            'diem_sv' => $c['diem_sv'],
            'created_at' => $now, 'updated_at' => $now,
        ], $chiTiet));

        // ── THÔNG BÁO MẪU ───────────────────────────────────────
        DB::table('thong_bao')->insert([
            [
                'tieu_de' => 'Mở đợt đánh giá rèn luyện HK2 2024-2025',
                'noi_dung' => 'Phòng CTSV thông báo mở đợt đánh giá rèn luyện HK2 2024-2025 từ ngày 01/05/2025 đến 31/05/2025. Sinh viên đăng nhập hệ thống để nộp phiếu.',
                'loai' => 'Đợt đánh giá',
                'doi_tuong_nhan' => 'Tất cả',
                'gui_boi' => $ctsvId,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'tieu_de' => 'Kết quả rèn luyện HK1 2024-2025 đã được công bố',
                'noi_dung' => 'Kết quả rèn luyện HK1 2024-2025 đã được chốt. Sinh viên xem kết quả trên hệ thống.',
                'loai' => 'Đợt đánh giá',
                'doi_tuong_nhan' => 'Role',
                'role_nhan' => 'SV',
                'gui_boi' => $ctsvId,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}
