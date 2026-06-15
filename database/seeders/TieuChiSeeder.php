<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TieuChiSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('username', 'admin')->value('id');

        // ── BỘ TIÊU CHÍ (5 nhóm theo Thông tư 16/2015) ─────────
        $boTieuChi = [
            ['ma_btc' => 'TC1', 'ten_btc' => 'Ý thức học tập',                      'thu_tu' => 1],
            ['ma_btc' => 'TC2', 'ten_btc' => 'Ý thức chấp hành pháp luật, nội quy', 'thu_tu' => 2],
            ['ma_btc' => 'TC3', 'ten_btc' => 'Ý thức tham gia hoạt động xã hội',    'thu_tu' => 3],
            ['ma_btc' => 'TC4', 'ten_btc' => 'Ý thức công dân trong quan hệ cộng đồng', 'thu_tu' => 4],
            ['ma_btc' => 'TC5', 'ten_btc' => 'Ý thức tham gia phong trào, CLB',     'thu_tu' => 5],
        ];
        DB::table('bo_tieu_chi')->insert(array_map(fn ($b) => array_merge($b, [
            'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]), $boTieuChi));

        $btcIds = DB::table('bo_tieu_chi')->pluck('id', 'ma_btc');

        // ── TIÊU CHÍ CHI TIẾT ───────────────────────────────────
        $tieuChi = [
            // TC1 - Học tập (30 điểm)
            ['bo_tc_id' => $btcIds['TC1'], 'ma_tc' => 'TC1.1', 'ten_tc' => 'Kết quả học tập (điểm GPA học kỳ)', 'loai' => 'Minh chứng', 'thu_tu' => 1],
            ['bo_tc_id' => $btcIds['TC1'], 'ma_tc' => 'TC1.2', 'ten_tc' => 'Tinh thần học tập, nghiên cứu khoa học', 'loai' => 'Tu đánh giá', 'thu_tu' => 2],
            ['bo_tc_id' => $btcIds['TC1'], 'ma_tc' => 'TC1.3', 'ten_tc' => 'Tham gia đầy đủ các buổi học', 'loai' => 'Tu đánh giá', 'thu_tu' => 3],
            ['bo_tc_id' => $btcIds['TC1'], 'ma_tc' => 'TC1.4', 'ten_tc' => 'Có thành tích trong học tập, nghiên cứu', 'loai' => 'Minh chứng', 'thu_tu' => 4],

            // TC2 - Chấp hành (25 điểm)
            ['bo_tc_id' => $btcIds['TC2'], 'ma_tc' => 'TC2.1', 'ten_tc' => 'Chấp hành pháp luật của Nhà nước', 'loai' => 'Tu đánh giá', 'thu_tu' => 1],
            ['bo_tc_id' => $btcIds['TC2'], 'ma_tc' => 'TC2.2', 'ten_tc' => 'Chấp hành nội quy, quy định của nhà trường', 'loai' => 'Tu đánh giá', 'thu_tu' => 2],
            ['bo_tc_id' => $btcIds['TC2'], 'ma_tc' => 'TC2.3', 'ten_tc' => 'Không vi phạm kỷ luật trong học kỳ', 'loai' => 'Tu đánh giá', 'thu_tu' => 3],
            ['bo_tc_id' => $btcIds['TC2'], 'ma_tc' => 'TC2.4', 'ten_tc' => 'Tham gia bảo vệ tài sản, cơ sở vật chất nhà trường', 'loai' => 'Tu đánh giá', 'thu_tu' => 4],

            // TC3 - Hoạt động xã hội (20 điểm)
            ['bo_tc_id' => $btcIds['TC3'], 'ma_tc' => 'TC3.1', 'ten_tc' => 'Tham gia hoạt động tình nguyện, từ thiện', 'loai' => 'Minh chứng', 'thu_tu' => 1],
            ['bo_tc_id' => $btcIds['TC3'], 'ma_tc' => 'TC3.2', 'ten_tc' => 'Tham gia hiến máu nhân đạo', 'loai' => 'Minh chứng', 'thu_tu' => 2],
            ['bo_tc_id' => $btcIds['TC3'], 'ma_tc' => 'TC3.3', 'ten_tc' => 'Đóng góp cho cộng đồng địa phương', 'loai' => 'Minh chứng', 'thu_tu' => 3],

            // TC4 - Quan hệ cộng đồng (10 điểm)
            ['bo_tc_id' => $btcIds['TC4'], 'ma_tc' => 'TC4.1', 'ten_tc' => 'Tham gia đầy đủ các cuộc họp lớp, khoa', 'loai' => 'Tu đánh giá', 'thu_tu' => 1],
            ['bo_tc_id' => $btcIds['TC4'], 'ma_tc' => 'TC4.2', 'ten_tc' => 'Tinh thần đoàn kết, giúp đỡ bạn bè', 'loai' => 'Tu đánh giá', 'thu_tu' => 2],
            ['bo_tc_id' => $btcIds['TC4'], 'ma_tc' => 'TC4.3', 'ten_tc' => 'Tham gia bầu cử, sinh hoạt chính trị', 'loai' => 'Tu đánh giá', 'thu_tu' => 3],

            // TC5 - CLB & phong trào (15 điểm)
            ['bo_tc_id' => $btcIds['TC5'], 'ma_tc' => 'TC5.1', 'ten_tc' => 'Tham gia sinh hoạt CLB thường xuyên', 'loai' => 'Minh chứng', 'thu_tu' => 1],
            ['bo_tc_id' => $btcIds['TC5'], 'ma_tc' => 'TC5.2', 'ten_tc' => 'Tham gia sự kiện do nhà trường, khoa tổ chức', 'loai' => 'Minh chứng', 'thu_tu' => 2],
            ['bo_tc_id' => $btcIds['TC5'], 'ma_tc' => 'TC5.3', 'ten_tc' => 'Đạt giải trong các cuộc thi, hội thao', 'loai' => 'Minh chứng', 'thu_tu' => 3],
            ['bo_tc_id' => $btcIds['TC5'], 'ma_tc' => 'TC5.4', 'ten_tc' => 'Giữ chức vụ trong tổ chức Đoàn, Hội, CLB', 'loai' => 'Minh chứng', 'thu_tu' => 4],
        ];

        DB::table('tieu_chi')->insert(array_map(fn ($t) => array_merge($t, [
            'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]), $tieuChi));

        // ── ĐIỂM TỐI ĐA THEO TIÊU CHÍ ──────────────────────────
        $tcIds = DB::table('tieu_chi')->pluck('id', 'ma_tc');
        $diemMax = [
            'TC1.1' => 15, 'TC1.2' => 5, 'TC1.3' => 5, 'TC1.4' => 5,
            'TC2.1' => 8,  'TC2.2' => 7, 'TC2.3' => 5, 'TC2.4' => 5,
            'TC3.1' => 8,  'TC3.2' => 6, 'TC3.3' => 6,
            'TC4.1' => 4,  'TC4.2' => 3, 'TC4.3' => 3,
            'TC5.1' => 5,  'TC5.2' => 4, 'TC5.3' => 3, 'TC5.4' => 3,
        ];

        foreach ($diemMax as $maTc => $max) {
            DB::table('diem_toi_da')->insert([
                'tc_id' => $tcIds[$maTc],
                'diem_max' => $max,
                'hoc_ky' => 'HK1_2024',
                'created_by' => $adminId,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // ── QUY TẮC TÍNH ĐIỂM ───────────────────────────────────
        DB::table('quy_tac_tinh_diem')->insert([
            [
                'ten_qt' => 'Quy tắc chuẩn – Thang 100 điểm',
                'mo_ta' => 'Áp dụng theo Thông tư 16/2015/TT-BGDĐT',
                'tong_diem_max' => 100,
                'nguong_xuat_sac' => 90,
                'nguong_tot' => 80,
                'nguong_kha' => 65,
                'nguong_tb' => 50,
                'ap_dung_tu' => '2024-01-01',
                'trang_thai' => 1,
                'created_by' => $adminId,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}
