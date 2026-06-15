<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class QlrlSeeder extends Seeder
{
    public function run(): void
    {
        $requiredTables = [
            'roles',
            'users',
            'khoa',
            'khoa_hoc',
            'lop',
            'sinh_vien',
            'co_van_hoc_tap',
            'can_bo_ctsv',
            'phan_cong_co_van',
            'bo_tieu_chi',
            'tieu_chi',
            'diem_toi_da',
            'quy_tac_tinh_diem',
            'dot_danh_gia',
        ];

        $missing = collect($requiredTables)->reject(fn (string $table) => Schema::hasTable($table));
        if ($missing->isNotEmpty()) {
            $this->command?->warn('Chua the seed schema QLRL moi. Thieu bang: '.$missing->implode(', '));

            return;
        }

        DB::transaction(function (): void {
            $adminRoleId = $this->upsertGetId('roles', 'ma_role', 'ADMIN', [
                'ten_role' => 'Quan tri he thong',
                'mo_ta' => 'Quan ly toan bo he thong diem ren luyen.',
            ]);
            $ctsvRoleId = $this->upsertGetId('roles', 'ma_role', 'CTSV', [
                'ten_role' => 'Can bo CTSV',
                'mo_ta' => 'Quan ly dot danh gia, minh chung, khieu nai va diem cuoi.',
            ]);
            $advisorRoleId = $this->upsertGetId('roles', 'ma_role', 'CV', [
                'ten_role' => 'Co van hoc tap',
                'mo_ta' => 'Duyet diem ren luyen cho lop duoc phan cong.',
            ]);
            $studentRoleId = $this->upsertGetId('roles', 'ma_role', 'SV', [
                'ten_role' => 'Sinh vien',
                'mo_ta' => 'Tu danh gia, nop minh chung va khieu nai ket qua.',
            ]);

            $password = Hash::make('12345678');

            $adminId = $this->upsertGetId('users', 'email', 'admin@qlrl.local', [
                'username' => 'admin',
                'password' => $password,
                'ho_ten' => 'Quan tri he thong',
                'role_id' => $adminRoleId,
                'trang_thai' => true,
            ]);
            $ctsvId = $this->upsertGetId('users', 'email', 'pctsv@itc.edu.vn', [
                'username' => 'pctsv',
                'password' => $password,
                'ho_ten' => 'Phong Cong tac Sinh vien',
                'role_id' => $ctsvRoleId,
                'trang_thai' => true,
            ]);
            $advisorUserId = $this->upsertGetId('users', 'email', 'cv@itc.edu.vn', [
                'username' => 'covan',
                'password' => $password,
                'ho_ten' => 'Co van Nguyen Van A',
                'role_id' => $advisorRoleId,
                'trang_thai' => true,
            ]);
            $studentUserId = $this->upsertGetId('users', 'email', 'sv@itc.edu.vn', [
                'username' => 'sv_demo',
                'password' => $password,
                'ho_ten' => 'Sinh vien Demo',
                'role_id' => $studentRoleId,
                'trang_thai' => true,
            ]);

            $khoaId = $this->upsertGetId('khoa', 'ma_khoa', 'CNTT', [
                'ten_khoa' => 'Cong nghe thong tin',
                'mo_ta' => 'Khoa Cong nghe thong tin',
                'trang_thai' => true,
            ]);
            $khoaHocId = $this->upsertGetId('khoa_hoc', 'ma_kh', 'K24', [
                'ten_kh' => 'Khoa 2024-2027',
                'nam_bat_dau' => 2024,
                'nam_ket_thuc' => 2027,
                'trang_thai' => true,
            ]);
            $lopId = $this->upsertGetId('lop', 'ma_lop', 'CNTT24A', [
                'ten_lop' => 'Cong nghe thong tin 24A',
                'khoa_id' => $khoaId,
                'khoa_hoc_id' => $khoaHocId,
                'trang_thai' => true,
            ]);

            $advisorId = $this->upsertGetId('co_van_hoc_tap', 'ma_cv', 'CV001', [
                'user_id' => $advisorUserId,
                'ho_ten' => 'Co van Nguyen Van A',
                'chuc_danh' => 'Giang vien',
                'khoa_id' => $khoaId,
                'so_dien_thoai' => '0900000001',
                'trang_thai' => true,
            ]);
            $this->upsertGetId('can_bo_ctsv', 'ma_cb', 'CTSV001', [
                'user_id' => $ctsvId,
                'ho_ten' => 'Phong Cong tac Sinh vien',
                'chuc_vu' => 'Can bo phu trach',
                'so_dien_thoai' => '0900000002',
                'trang_thai' => true,
            ]);
            $studentId = $this->upsertGetId('sinh_vien', 'ma_sv', 'SV001', [
                'user_id' => $studentUserId,
                'ho_ten' => 'Sinh vien Demo',
                'gioi_tinh' => $this->enumValue('sinh_vien', 'gioi_tinh', 0, 'Nam'),
                'lop_id' => $lopId,
                'khoa_id' => $khoaId,
                'khoa_hoc_id' => $khoaHocId,
                'so_dien_thoai' => '0900000003',
                'trang_thai' => true,
            ]);

            DB::table('phan_cong_co_van')->updateOrInsert(
                ['co_van_id' => $advisorId, 'lop_id' => $lopId, 'hoc_ky' => 'HK1_2026'],
                ['trang_thai' => true, 'updated_at' => now(), 'created_at' => now()],
            );

            $criteriaGroups = [
                ['ma_btc' => 'YTHUC', 'ten_btc' => 'Y thuc hoc tap', 'thu_tu' => 1],
                ['ma_btc' => 'NOIQUY', 'ten_btc' => 'Chap hanh noi quy', 'thu_tu' => 2],
                ['ma_btc' => 'HOATDONG', 'ten_btc' => 'Hoat dong phong trao', 'thu_tu' => 3],
                ['ma_btc' => 'CONGDONG', 'ten_btc' => 'Trach nhiem cong dong', 'thu_tu' => 4],
            ];

            $groupIds = [];
            foreach ($criteriaGroups as $group) {
                $groupIds[$group['ma_btc']] = $this->upsertGetId('bo_tieu_chi', 'ma_btc', $group['ma_btc'], [
                    'ten_btc' => $group['ten_btc'],
                    'thu_tu' => $group['thu_tu'],
                    'trang_thai' => true,
                ]);
            }

            $criteria = [
                ['TC01', 'Di hoc day du, dung gio va co thai do hoc tap tot', 'YTHUC', 20, 1],
                ['TC02', 'Khong vi pham quy che, noi quy nha truong', 'NOIQUY', 25, 2],
                ['TC03', 'Tham gia hoat dong do khoa, truong hoac CLB to chuc', 'HOATDONG', 25, 3],
                ['TC04', 'Tham gia cong tac xa hoi, tinh nguyen hoac ho tro tap the', 'CONGDONG', 20, 4],
                ['TC05', 'Co thanh tich hoac dong gop noi bat duoc xac nhan', 'CONGDONG', 10, 5],
            ];

            foreach ($criteria as [$code, $name, $groupCode, $maxScore, $order]) {
                $criterionId = $this->upsertGetId('tieu_chi', 'ma_tc', $code, [
                    'bo_tc_id' => $groupIds[$groupCode],
                    'ten_tc' => $name,
                    'loai' => $this->enumValue('tieu_chi', 'loai', $code === 'TC05' ? 1 : 0, 'Tu danh gia'),
                    'thu_tu' => $order,
                    'trang_thai' => true,
                ]);

                DB::table('diem_toi_da')->updateOrInsert(
                    ['tc_id' => $criterionId, 'hoc_ky' => 'HK1_2026'],
                    [
                        'diem_max' => $maxScore,
                        'ap_dung_tu' => now()->toDateString(),
                        'created_by' => $adminId,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ],
                );
            }

            $ruleId = $this->upsertGetId('quy_tac_tinh_diem', 'ten_qt', 'Thang diem ren luyen 100', [
                'tong_diem_max' => 100,
                'nguong_xuat_sac' => 90,
                'nguong_tot' => 80,
                'nguong_kha' => 65,
                'nguong_tb' => 50,
                'ap_dung_tu' => now()->toDateString(),
                'trang_thai' => true,
                'created_by' => $adminId,
            ]);

            $dotId = $this->upsertGetId('dot_danh_gia', 'ma_dot', 'HK1_2026', [
                'ten_dot' => 'Danh gia ren luyen HK1 nam hoc 2026-2027',
                'hoc_ky' => 'HK1_2026',
                'nam_hoc' => '2026-2027',
                'quy_tac_id' => $ruleId,
                'ngay_bat_dau' => now()->subDays(7)->toDateString(),
                'ngay_ket_thuc' => now()->addDays(30)->toDateString(),
                'trang_thai' => $this->enumValue('dot_danh_gia', 'trang_thai', 1, 'Dang mo'),
                'mo_ta' => 'Dot danh gia mau de phat trien chuc nang theo schema QLRL moi.',
                'created_by' => $adminId,
            ]);

            DB::table('phieu_danh_gia')->updateOrInsert(
                ['dot_id' => $dotId, 'sv_id' => $studentId],
                [
                    'trang_thai' => $this->enumValue('phieu_danh_gia', 'trang_thai', 0, 'Chua nop'),
                    'updated_at' => now(),
                    'created_at' => now(),
                ],
            );
        });
    }

    private function upsertGetId(string $table, string $key, mixed $value, array $attributes): int
    {
        DB::table($table)->updateOrInsert(
            [$key => $value],
            $attributes + ['updated_at' => now(), 'created_at' => now()],
        );

        return (int) DB::table($table)->where($key, $value)->value('id');
    }

    private function enumValue(string $table, string $column, int $index, string $fallback): string
    {
        try {
            $definition = DB::selectOne("SHOW COLUMNS FROM `$table` LIKE ?", [$column]);
            preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $definition?->Type ?? '', $matches);

            return stripslashes($matches[1][$index] ?? $fallback);
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
