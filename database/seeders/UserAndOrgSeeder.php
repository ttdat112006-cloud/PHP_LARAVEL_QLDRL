<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAndOrgSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Seed DonVi
        $donViPctsId = DB::table('don_vi')->insertGetId([
            'ma_don_vi' => 'P_CTSV',
            'ten_don_vi' => 'Phòng Công tác Sinh viên',
            'loai_don_vi' => 'phong_ban',
            'trang_thai' => 'hoat_dong',
        ]);

        $donViKhoaItId = DB::table('don_vi')->insertGetId([
            'ma_don_vi' => 'K_CNTT',
            'ten_don_vi' => 'Khoa Công nghệ thông tin',
            'loai_don_vi' => 'khoa',
            'trang_thai' => 'hoat_dong',
        ]);

        // 2. Seed Khoa
        $khoaItId = DB::table('khoa')->insertGetId([
            'ma_khoa' => 'CNTT',
            'ten_khoa' => 'Khoa Công nghệ thông tin',
            'don_vi_id' => $donViKhoaItId,
            'trang_thai' => 'hoat_dong',
        ]);

        // 3. Seed Nganh
        $nganhItId = DB::table('nganh')->insertGetId([
            'khoa_id' => $khoaItId,
            'ma_nganh' => '7480201',
            'ten_nganh' => 'Công nghệ thông tin',
            'trang_thai' => 'hoat_dong',
        ]);

        // 4. Seed HeDaoTao
        $heCaoDangId = DB::table('he_dao_tao')->where('ma_he', 'cao_dang')->value('id');

        // 5. Seed Lop
        $lopId = DB::table('lop')->insertGetId([
            'nganh_id' => $nganhItId,
            'he_dao_tao_id' => $heCaoDangId,
            'ma_lop' => 'CD-CNTT-21A',
            'ten_lop' => 'Lớp Cao đẳng Công nghệ thông tin 21A',
            'khoa_hoc' => 'Kóa 21',
            'nam_nhap_hoc' => 2021,
            'trang_thai' => 'hoat_dong',
        ]);

        // Helper roles lookup
        $roleAdminId = DB::table('vai_tro')->where('ma_vai_tro', 'admin_he_thong')->value('id');
        $rolePctsvId = DB::table('vai_tro')->where('ma_vai_tro', 'phong_ctsv')->value('id');
        $roleCovanId = DB::table('vai_tro')->where('ma_vai_tro', 'co_van_hoc_tap')->value('id');
        $roleGiangvienId = DB::table('vai_tro')->where('ma_vai_tro', 'giang_vien')->value('id');
        $roleSinhvienId = DB::table('vai_tro')->where('ma_vai_tro', 'sinh_vien')->value('id');
        $roleBcsId = DB::table('vai_tro')->where('ma_vai_tro', 'ban_can_su_lop')->value('id');

        // Helper user creator
        $createUser = function ($email, $roleIds, $scope = 'toan_truong', $scopeId = null) use ($password) {
            $userId = DB::table('nguoi_dung')->insertGetId([
                'email' => $email,
                'mat_khau_hash' => $password,
                'da_xac_thuc_email' => true,
                'trang_thai' => 'hoat_dong',
            ]);

            foreach ((array)$roleIds as $roleId) {
                DB::table('nguoi_dung_vai_tro')->insert([
                    'nguoi_dung_id' => $userId,
                    'vai_tro_id' => $roleId,
                    'loai_pham_vi' => $scope,
                    'pham_vi_id' => $scopeId,
                    'trang_thai' => 'hoat_dong',
                ]);
            }

            return $userId;
        };

        // Create Admin
        $createUser('admin@itc.edu.vn', $roleAdminId);

        // Create PCTSV
        $pctsvUser = $createUser('pctsv@itc.edu.vn', $rolePctsvId);
        DB::table('nhan_su')->insert([
            'nguoi_dung_id' => $pctsvUser,
            'don_vi_id' => $donViPctsId,
            'ma_nhan_su' => 'PCTSV001',
            'ho_ten' => 'Lê Văn Quyết',
            'chuc_vu' => 'Cán bộ phòng CTSV',
            'loai_nhan_su' => 'nhan_vien',
            'trang_thai' => 'hoat_dong',
        ]);

        // Create Advisor (Cố vấn)
        $covanUser = $createUser('covan@itc.edu.vn', [$roleCovanId, $roleGiangvienId], 'lop', $lopId);
        $covanNhanSuId = DB::table('nhan_su')->insertGetId([
            'nguoi_dung_id' => $covanUser,
            'don_vi_id' => $donViKhoaItId,
            'ma_nhan_su' => 'GV001',
            'ho_ten' => 'Nguyễn Cố Vấn',
            'chuc_vu' => 'Giảng viên khoa CNTT',
            'loai_nhan_su' => 'giang_vien',
            'trang_thai' => 'hoat_dong',
        ]);

        $namHocId = DB::table('nam_hoc')->where('ten_nam_hoc', '2025-2026')->value('id');
        DB::table('phan_cong_co_van')->insert([
            'nhan_su_id' => $covanNhanSuId,
            'lop_id' => $lopId,
            'nam_hoc_id' => $namHocId,
            'hoc_ky' => 'Học kỳ 1',
            'trang_thai' => 'hoat_dong',
        ]);

        // Create Subject Teacher (Giảng viên bộ môn)
        $giangvienUser = $createUser('giangvien@itc.edu.vn', $roleGiangvienId, 'khoa', $khoaItId);
        DB::table('nhan_su')->insert([
            'nguoi_dung_id' => $giangvienUser,
            'don_vi_id' => $donViKhoaItId,
            'ma_nhan_su' => 'GV002',
            'ho_ten' => 'Trần Bộ Môn',
            'chuc_vu' => 'Giảng viên bộ môn',
            'loai_nhan_su' => 'giang_vien',
            'trang_thai' => 'hoat_dong',
        ]);

        // Create Class Monitor (Ban cán sự lớp - cũng là Sinh viên)
        $bcsUser = $createUser('bancansu@itc.edu.vn', [$roleSinhvienId, $roleBcsId], 'lop', $lopId);
        $bcsSvId = DB::table('sinh_vien')->insertGetId([
            'nguoi_dung_id' => $bcsUser,
            'lop_id' => $lopId,
            'ma_sinh_vien' => 'SV001',
            'ho_ten' => 'Phạm Lớp Trưởng',
            'gioi_tinh' => 'Nam',
            'trang_thai_hoc_tap' => 'dang_hoc',
        ]);
        DB::table('sinh_vien_vai_tro_lop')->insert([
            'sinh_vien_id' => $bcsSvId,
            'lop_id' => $lopId,
            'vai_tro_lop' => 'Lớp trưởng',
            'trang_thai' => 'hoat_dong',
        ]);

        // Create Normal Student
        $sinhvienUser = $createUser('sinhvien@itc.edu.vn', $roleSinhvienId, 'lop', $lopId);
        DB::table('sinh_vien')->insert([
            'nguoi_dung_id' => $sinhvienUser,
            'lop_id' => $lopId,
            'ma_sinh_vien' => 'SV002',
            'ho_ten' => 'Nguyễn Sinh Viên',
            'gioi_tinh' => 'Nữ',
            'trang_thai_hoc_tap' => 'dang_hoc',
        ]);

        echo "Seeded users, units, classes, and subjects successfully!\n";
    }
}
