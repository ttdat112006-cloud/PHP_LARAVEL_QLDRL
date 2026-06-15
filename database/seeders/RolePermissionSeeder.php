<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ── ROLES ──────────────────────────────────────────────
        $roles = [
            ['ma_role' => 'ADMIN', 'ten_role' => 'Quản trị hệ thống',  'mo_ta' => 'Toàn quyền hệ thống'],
            ['ma_role' => 'CTSV',  'ten_role' => 'Cán bộ CTSV',         'mo_ta' => 'Quản lý đợt đánh giá, duyệt điểm cuối, báo cáo'],
            ['ma_role' => 'CV',    'ten_role' => 'Cố vấn học tập',       'mo_ta' => 'Duyệt phiếu và điểm lớp phụ trách'],
            ['ma_role' => 'SV',    'ten_role' => 'Sinh viên',            'mo_ta' => 'Tự đánh giá, nộp minh chứng, xem kết quả'],
        ];
        DB::table('roles')->insert(array_map(fn ($r) => array_merge($r, [
            'created_at' => now(), 'updated_at' => now(),
        ]), $roles));

        // ── PERMISSIONS ────────────────────────────────────────
        $permissions = [
            // Module: Sinh viên
            ['ma_permission' => 'sv.view',      'ten_permission' => 'Xem danh sách sinh viên',         'module' => 'SV'],
            ['ma_permission' => 'sv.create',    'ten_permission' => 'Thêm sinh viên',                  'module' => 'SV'],
            ['ma_permission' => 'sv.edit',      'ten_permission' => 'Sửa thông tin sinh viên',         'module' => 'SV'],
            ['ma_permission' => 'sv.delete',    'ten_permission' => 'Xóa sinh viên',                   'module' => 'SV'],
            ['ma_permission' => 'sv.import',    'ten_permission' => 'Import sinh viên từ Excel',       'module' => 'SV'],

            // Module: Cố vấn học tập
            ['ma_permission' => 'cv.view',      'ten_permission' => 'Xem danh sách cố vấn',            'module' => 'CV'],
            ['ma_permission' => 'cv.manage',    'ten_permission' => 'Quản lý cố vấn học tập',          'module' => 'CV'],

            // Module: Cơ cấu đào tạo
            ['ma_permission' => 'khoa.manage',  'ten_permission' => 'Quản lý khoa',                    'module' => 'KHOA'],
            ['ma_permission' => 'kh.manage',    'ten_permission' => 'Quản lý khóa học',                'module' => 'KH'],
            ['ma_permission' => 'lop.manage',   'ten_permission' => 'Quản lý lớp',                     'module' => 'LOP'],
            ['ma_permission' => 'pc.manage',    'ten_permission' => 'Phân công cố vấn học tập',        'module' => 'PC'],

            // Module: CLB
            ['ma_permission' => 'clb.view',     'ten_permission' => 'Xem danh sách CLB',               'module' => 'CLB'],
            ['ma_permission' => 'clb.manage',   'ten_permission' => 'Quản lý CLB',                     'module' => 'CLB'],
            ['ma_permission' => 'tv.manage',    'ten_permission' => 'Quản lý thành viên CLB',          'module' => 'CLB'],
            ['ma_permission' => 'cn.manage',    'ten_permission' => 'Chỉ định chủ nhiệm CLB',          'module' => 'CLB'],
            ['ma_permission' => 'sk.manage',    'ten_permission' => 'Quản lý sự kiện',                 'module' => 'CLB'],

            // Module: Tiêu chí
            ['ma_permission' => 'tc.view',      'ten_permission' => 'Xem tiêu chí',                    'module' => 'TC'],
            ['ma_permission' => 'tc.manage',    'ten_permission' => 'Quản lý bộ tiêu chí',             'module' => 'TC'],
            ['ma_permission' => 'max.manage',   'ten_permission' => 'Cấu hình điểm tối đa',            'module' => 'TC'],
            ['ma_permission' => 'qt.manage',    'ten_permission' => 'Quản lý quy tắc tính điểm',       'module' => 'TC'],

            // Module: Đợt đánh giá
            ['ma_permission' => 'dot.view',     'ten_permission' => 'Xem đợt đánh giá',                'module' => 'DOT'],
            ['ma_permission' => 'dot.create',   'ten_permission' => 'Tạo đợt đánh giá',               'module' => 'DOT'],
            ['ma_permission' => 'dot.open',     'ten_permission' => 'Mở/Đóng đợt đánh giá',           'module' => 'DOT'],
            ['ma_permission' => 'dot.extend',   'ten_permission' => 'Gia hạn thời gian',               'module' => 'DOT'],

            // Module: Phiếu đánh giá
            ['ma_permission' => 'phieu.self',       'ten_permission' => 'Tự đánh giá (SV nộp phiếu)',  'module' => 'PHIEU'],
            ['ma_permission' => 'phieu.cv_duyet',   'ten_permission' => 'Cố vấn duyệt phiếu',          'module' => 'PHIEU'],
            ['ma_permission' => 'phieu.ctsv_duyet', 'ten_permission' => 'CTSV duyệt điểm cuối',        'module' => 'PHIEU'],
            ['ma_permission' => 'phieu.lock',        'ten_permission' => 'Khóa kết quả',               'module' => 'PHIEU'],

            // Module: Minh chứng
            ['ma_permission' => 'mc.upload',    'ten_permission' => 'Tải lên minh chứng',              'module' => 'MC'],
            ['ma_permission' => 'mc.duyet',     'ten_permission' => 'Duyệt minh chứng',                'module' => 'MC'],

            // Module: Khiếu nại
            ['ma_permission' => 'kn.create',    'ten_permission' => 'Gửi khiếu nại',                   'module' => 'KN'],
            ['ma_permission' => 'kn.manage',    'ten_permission' => 'Xử lý khiếu nại',                 'module' => 'KN'],

            // Module: Báo cáo
            ['ma_permission' => 'report.view',  'ten_permission' => 'Xem báo cáo thống kê',            'module' => 'REPORT'],
            ['ma_permission' => 'report.export', 'ten_permission' => 'Xuất Excel/PDF',                  'module' => 'REPORT'],
            ['ma_permission' => 'report.khoa',  'ten_permission' => 'Báo cáo theo khoa',               'module' => 'REPORT'],
            ['ma_permission' => 'report.lop',   'ten_permission' => 'Báo cáo theo lớp',                'module' => 'REPORT'],

            // Module: Hệ thống
            ['ma_permission' => 'tb.manage',    'ten_permission' => 'Quản lý thông báo',               'module' => 'HT'],
            ['ma_permission' => 'log.view',     'ten_permission' => 'Xem nhật ký hệ thống',            'module' => 'HT'],
            ['ma_permission' => 'role.manage',  'ten_permission' => 'Phân quyền hệ thống',             'module' => 'HT'],
        ];

        DB::table('permissions')->insert(array_map(fn ($p) => array_merge($p, [
            'created_at' => now(), 'updated_at' => now(),
        ]), $permissions));

        // ── ROLE → PERMISSIONS mapping ─────────────────────────
        $allPerms = DB::table('permissions')->pluck('id', 'ma_permission');
        $roles = DB::table('roles')->pluck('id', 'ma_role');

        // ADMIN: tất cả quyền
        $adminPerms = $allPerms->map(fn ($id) => [
            'role_id' => $roles['ADMIN'], 'permission_id' => $id,
        ])->values()->toArray();
        DB::table('role_permissions')->insert($adminPerms);

        // CTSV: quản lý đợt, duyệt điểm cuối, báo cáo, thông báo, CLB
        $ctsvPerms = [
            'sv.view', 'cv.view', 'khoa.manage', 'kh.manage', 'lop.manage', 'pc.manage',
            'clb.view', 'clb.manage', 'tv.manage', 'cn.manage', 'sk.manage',
            'tc.view', 'tc.manage', 'max.manage', 'qt.manage',
            'dot.view', 'dot.create', 'dot.open', 'dot.extend',
            'phieu.ctsv_duyet', 'phieu.lock', 'mc.duyet',
            'kn.manage',
            'report.view', 'report.export', 'report.khoa', 'report.lop',
            'tb.manage', 'log.view',
        ];
        DB::table('role_permissions')->insert(
            collect($ctsvPerms)->map(fn ($p) => [
                'role_id' => $roles['CTSV'],
                'permission_id' => $allPerms[$p],
            ])->toArray()
        );

        // CV: xem SV lớp mình, duyệt phiếu, xem báo cáo lớp
        $cvPerms = [
            'sv.view',
            'dot.view',
            'phieu.cv_duyet', 'mc.duyet',
            'kn.manage',
            'report.view', 'report.lop',
            'tb.manage',
        ];
        DB::table('role_permissions')->insert(
            collect($cvPerms)->map(fn ($p) => [
                'role_id' => $roles['CV'],
                'permission_id' => $allPerms[$p],
            ])->toArray()
        );

        // SV: tự đánh giá, nộp minh chứng, gửi khiếu nại, xem kết quả
        $svPerms = [
            'dot.view',
            'phieu.self', 'mc.upload',
            'kn.create',
            'clb.view', 'sk.manage',
        ];
        DB::table('role_permissions')->insert(
            collect($svPerms)->map(fn ($p) => [
                'role_id' => $roles['SV'],
                'permission_id' => $allPerms[$p],
            ])->toArray()
        );
    }
}
