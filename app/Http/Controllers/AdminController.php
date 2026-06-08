<?php

namespace App\Http\Controllers;

use App\Models\NguoiDung;
use App\Models\SinhVien;
use App\Models\NhanSu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function storeUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:nguoi_dung,email',
            'mat_khau' => 'required|string|min:6',
            'ho_ten' => 'required|string|max:255',
            'vai_tro' => 'required|string|exists:vai_tro,ma_vai_tro',
        ]);

        $vaiTro = $request->vai_tro;

        if ($vaiTro === 'sinh_vien' || $vaiTro === 'ban_can_su_lop') {
            $request->validate([
                'ma_sinh_vien' => 'required|string|unique:sinh_vien,ma_sinh_vien',
                'lop_id' => 'required|exists:lop,id',
            ]);
        } else {
            $request->validate([
                'ma_nhan_su' => 'required|string|unique:nhan_su,ma_nhan_su',
                'don_vi_id' => 'required|exists:don_vi,id',
            ]);
        }

        if ($vaiTro === 'giang_vien') {
            $request->validate([
                'lop_co_van_id' => 'nullable|exists:lop,id',
            ]);
        }

        DB::transaction(function () use ($request, $vaiTro) {
            // 1. Create NguoiDung
            $user = NguoiDung::create([
                'email' => $request->email,
                'mat_khau_hash' => Hash::make($request->mat_khau),
                'da_xac_thuc_email' => true,
                'trang_thai' => 'hoat_dong',
            ]);

            // 2. Assign Role(s)
            $roleCodes = [$vaiTro];
            if ($vaiTro === 'ban_can_su_lop') {
                $roleCodes[] = 'sinh_vien'; // Class monitor is also a student
            }

            foreach ($roleCodes as $code) {
                $roleId = DB::table('vai_tro')->where('ma_vai_tro', $code)->value('id');
                DB::table('nguoi_dung_vai_tro')->insert([
                    'nguoi_dung_id' => $user->id,
                    'vai_tro_id' => $roleId,
                    'loai_pham_vi' => ($vaiTro === 'sinh_vien' || $vaiTro === 'ban_can_su_lop') ? 'lop' : 'toan_truong',
                    'pham_vi_id' => ($vaiTro === 'sinh_vien' || $vaiTro === 'ban_can_su_lop') ? $request->lop_id : null,
                    'trang_thai' => 'hoat_dong',
                ]);
            }

            // 3. Create SinhVien or NhanSu record
            if ($vaiTro === 'sinh_vien' || $vaiTro === 'ban_can_su_lop') {
                $sinhVienId = DB::table('sinh_vien')->insertGetId([
                    'nguoi_dung_id' => $user->id,
                    'lop_id' => $request->lop_id,
                    'ma_sinh_vien' => $request->ma_sinh_vien,
                    'ho_ten' => $request->ho_ten,
                    'trang_thai_hoc_tap' => 'dang_hoc',
                ]);

                if ($vaiTro === 'ban_can_su_lop') {
                    DB::table('sinh_vien_vai_tro_lop')->insert([
                        'sinh_vien_id' => $sinhVienId,
                        'lop_id' => $request->lop_id,
                        'vai_tro_lop' => 'Ban cán sự',
                        'trang_thai' => 'hoat_dong',
                    ]);
                }
            } else {
                $nhanSuId = DB::table('nhan_su')->insertGetId([
                    'nguoi_dung_id' => $user->id,
                    'don_vi_id' => $request->don_vi_id,
                    'ma_nhan_su' => $request->ma_nhan_su,
                    'ho_ten' => $request->ho_ten,
                    'chuc_vu' => ($vaiTro === 'giang_vien') ? 'Giảng viên' : (($vaiTro === 'phong_ctsv') ? 'Cán bộ phòng CTSV' : 'Nhân sự BTC'),
                    'loai_nhan_su' => ($vaiTro === 'giang_vien') ? 'giang_vien' : 'nhan_vien',
                    'trang_thai' => 'hoat_dong',
                ]);

                // 4. Assign Advisor if applicable
                if ($vaiTro === 'giang_vien' && $request->lop_co_van_id) {
                    // Find active school year and term
                    $kyDanhGia = DB::table('ky_danh_gia')->first();
                    $namHocId = $kyDanhGia ? $kyDanhGia->nam_hoc_id : DB::table('nam_hoc')->value('id');
                    $hocKy = $kyDanhGia ? $kyDanhGia->hoc_ky : 'Học kỳ 1';

                    if ($namHocId) {
                        DB::table('phan_cong_co_van')->insert([
                            'nhan_su_id' => $nhanSuId,
                            'lop_id' => $request->lop_co_van_id,
                            'nam_hoc_id' => $namHocId,
                            'hoc_ky' => $hocKy,
                            'trang_thai' => 'hoat_dong',
                        ]);
                    }
                }
            }
        });

        return back()->with('success', 'Tạo tài khoản người dùng mới thành công!');
    }

    /**
     * Create advised class and strictly assign advisor.
     */
    public function createClass(Request $request)
    {
        $request->validate([
            'ma_lop' => 'required|string|unique:lop,ma_lop',
            'ten_lop' => 'required|string|max:255',
            'nganh_id' => 'required|exists:nganh,id',
            'he_dao_tao_id' => 'required|exists:he_dao_tao,id',
            'khoa_hoc' => 'required|string|max:50',
            'nam_nhap_hoc' => 'required|integer',
            'nhan_su_id' => 'required|exists:nhan_su,id', // Advisor teacher is strictly required
        ]);

        DB::transaction(function () use ($request) {
            // Create Class
            $lopId = DB::table('lop')->insertGetId([
                'ma_lop' => $request->ma_lop,
                'ten_lop' => $request->ten_lop,
                'nganh_id' => $request->nganh_id,
                'he_dao_tao_id' => $request->he_dao_tao_id,
                'khoa_hoc' => $request->khoa_hoc,
                'nam_nhap_hoc' => $request->nam_nhap_hoc,
                'trang_thai' => 'hoat_dong',
            ]);

            // Retrieve school year & term
            $kyDanhGia = DB::table('ky_danh_gia')->first();
            $namHocId = $kyDanhGia ? $kyDanhGia->nam_hoc_id : DB::table('nam_hoc')->value('id');
            $hocKy = $kyDanhGia ? $kyDanhGia->hoc_ky : 'Học kỳ 1';

            if ($namHocId) {
                // Create advisor assignment
                DB::table('phan_cong_co_van')->insert([
                    'nhan_su_id' => $request->nhan_su_id,
                    'lop_id' => $lopId,
                    'nam_hoc_id' => $namHocId,
                    'hoc_ky' => $hocKy,
                    'trang_thai' => 'hoat_dong',
                ]);
            }
        });

        return back()->with('success', 'Tạo lớp cố vấn sinh hoạt và bổ nhiệm cố vấn thành công!');
    }

    /**
     * Create course section and strictly assign teaching teacher.
     */
    public function createCourseSection(Request $request)
    {
        $request->validate([
            'ma_lop_hoc_phan' => 'required|string|unique:lop_hoc_phan,ma_lop_hoc_phan',
            'mon_hoc_id' => 'required|exists:mon_hoc,id',
            'nhan_su_id' => 'required|exists:nhan_su,id', // Taught teacher is strictly required
            'nam_hoc_id' => 'required|exists:nam_hoc,id',
            'hoc_ky' => 'required|string|max:50',
        ]);

        DB::table('lop_hoc_phan')->insert([
            'ma_lop_hoc_phan' => $request->ma_lop_hoc_phan,
            'mon_hoc_id' => $request->mon_hoc_id,
            'nhan_su_id' => $request->nhan_su_id,
            'nam_hoc_id' => $request->nam_hoc_id,
            'hoc_ky' => $request->hoc_ky,
            'trang_thai' => 'hoat_dong',
        ]);

        return back()->with('success', 'Tạo lớp học phần và phân công giảng dạy thành công!');
    }

    /**
     * Allocate / reallocate student to another advised class.
     */
    public function allocateStudent(Request $request)
    {
        $request->validate([
            'sinh_vien_id' => 'required|exists:sinh_vien,id',
            'lop_id' => 'required|exists:lop,id',
        ]);

        DB::transaction(function () use ($request) {
            $student = SinhVien::findOrFail($request->sinh_vien_id);
            $oldLopId = $student->lop_id;
            
            // 1. Update Student class
            $student->update(['lop_id' => $request->lop_id]);

            // 2. Update role scope in nguoi_dung_vai_tro
            DB::table('nguoi_dung_vai_tro')
                ->where('nguoi_dung_id', $student->nguoi_dung_id)
                ->where('loai_pham_vi', 'lop')
                ->where('pham_vi_id', $oldLopId)
                ->update(['pham_vi_id' => $request->lop_id]);

            // 3. Update class monitor table if active
            DB::table('sinh_vien_vai_tro_lop')
                ->where('sinh_vien_id', $student->id)
                ->where('lop_id', $oldLopId)
                ->update(['lop_id' => $request->lop_id]);
        });

        return back()->with('success', 'Phân bổ và chuyển lớp sinh hoạt cho sinh viên thành công!');
    }

    /**
     * Create a new evaluation period.
     */
    public function createEvaluationPeriod(Request $request)
    {
        $request->validate([
            'nam_hoc_id' => 'required|exists:nam_hoc,id',
            'bo_tieu_chi_id' => 'required|exists:bo_tieu_chi,id',
            'hoc_ky' => 'required|string|max:50',
            'ten_ky_danh_gia' => 'required|string|max:255',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date|after_or_equal:ngay_bat_dau',
            'han_sinh_vien_tu_danh_gia' => 'nullable|date',
            'han_lop_duyet' => 'nullable|date',
            'han_co_van_duyet' => 'nullable|date',
            'han_pctsv_duyet' => 'nullable|date',
            'trang_thai' => 'required|in:dang_mo,da_dong,chua_mo',
        ]);

        DB::transaction(function () use ($request) {
            $user = auth()->user();

            if ($request->trang_thai === 'dang_mo') {
                DB::table('ky_danh_gia')
                    ->where('trang_thai', 'dang_mo')
                    ->update(['trang_thai' => 'da_dong']);
            }

            DB::table('ky_danh_gia')->insert([
                'nam_hoc_id' => $request->nam_hoc_id,
                'bo_tieu_chi_id' => $request->bo_tieu_chi_id,
                'hoc_ky' => $request->hoc_ky,
                'ten_ky_danh_gia' => $request->ten_ky_danh_gia,
                'ngay_bat_dau' => $request->ngay_bat_dau,
                'ngay_ket_thuc' => $request->ngay_ket_thuc,
                'han_sinh_vien_tu_danh_gia' => $request->han_sinh_vien_tu_danh_gia,
                'han_lop_duyet' => $request->han_lop_duyet,
                'han_co_van_duyet' => $request->han_co_van_duyet,
                'han_pctsv_duyet' => $request->han_pctsv_duyet,
                'trang_thai' => $request->trang_thai,
                'nguoi_tao_id' => $user ? $user->id : null,
            ]);
        });

        return back()->with('success', 'Tạo kỳ đánh giá mới thành công!');
    }

    /**
     * Toggle active status of an evaluation period.
     */
    public function toggleEvaluationPeriod(Request $request, $id)
    {
        $period = DB::table('ky_danh_gia')->where('id', $id)->first();
        if (!$period) {
            return back()->withErrors(['message' => 'Kỳ đánh giá không tồn tại.']);
        }

        $newStatus = ($period->trang_thai === 'dang_mo') ? 'da_dong' : 'dang_mo';

        DB::transaction(function () use ($id, $newStatus) {
            if ($newStatus === 'dang_mo') {
                DB::table('ky_danh_gia')
                    ->where('trang_thai', 'dang_mo')
                    ->update(['trang_thai' => 'da_dong']);
            }

            DB::table('ky_danh_gia')
                ->where('id', $id)
                ->update(['trang_thai' => $newStatus]);
        });

        return back()->with('success', 'Thay đổi trạng thái kỳ đánh giá thành công!');
    }

    /**
     * Create a new criterion.
     */
    public function createCriterion(Request $request)
    {
        $request->validate([
            'bo_tieu_chi_id' => 'required|exists:bo_tieu_chi,id',
            'tieu_chi_cha_id' => 'nullable|exists:tieu_chi,id',
            'ma_tieu_chi' => 'required|string|max:100',
            'ten_tieu_chi' => 'required|string|max:500',
            'diem_toi_da' => 'required|numeric|min:0|max:100',
            'cho_phep_sinh_vien_tu_khai' => 'nullable|boolean',
            'bat_buoc_minh_chung' => 'nullable|boolean',
        ]);

        $exists = DB::table('tieu_chi')
            ->where('bo_tieu_chi_id', $request->bo_tieu_chi_id)
            ->where('ma_tieu_chi', $request->ma_tieu_chi)
            ->exists();

        if ($exists) {
            return back()->withErrors(['ma_tieu_chi' => 'Mã tiêu chí này đã tồn tại trong bộ tiêu chí đã chọn.']);
        }

        $capDo = 1;
        if ($request->tieu_chi_cha_id) {
            $parent = DB::table('tieu_chi')->where('id', $request->tieu_chi_cha_id)->first();
            if ($parent) {
                $capDo = $parent->cap_do + 1;
            }
        }

        $maxThuTu = DB::table('tieu_chi')
            ->where('bo_tieu_chi_id', $request->bo_tieu_chi_id)
            ->where('tieu_chi_cha_id', $request->tieu_chi_cha_id)
            ->max('thu_tu');
        $thuTu = ($maxThuTu !== null) ? $maxThuTu + 1 : 1;

        DB::table('tieu_chi')->insert([
            'bo_tieu_chi_id' => $request->bo_tieu_chi_id,
            'tieu_chi_cha_id' => $request->tieu_chi_cha_id,
            'ma_tieu_chi' => $request->ma_tieu_chi,
            'ten_tieu_chi' => $request->ten_tieu_chi,
            'diem_toi_da' => $request->diem_toi_da,
            'cho_phep_sinh_vien_tu_khai' => $request->has('cho_phep_sinh_vien_tu_khai') ? $request->cho_phep_sinh_vien_tu_khai : true,
            'bat_buoc_minh_chung' => $request->has('bat_buoc_minh_chung') ? $request->bat_buoc_minh_chung : false,
            'cap_do' => $capDo,
            'thu_tu' => $thuTu,
            'trang_thai' => 'hoat_dong',
        ]);

        return back()->with('success', 'Tạo tiêu chí rèn luyện mới thành công!');
    }

    /**
     * Update an existing criterion.
     */
    public function updateCriterion(Request $request, $id)
    {
        $request->validate([
            'ten_tieu_chi' => 'required|string|max:500',
            'diem_toi_da' => 'required|numeric|min:0|max:100',
        ]);

        $exists = DB::table('tieu_chi')->where('id', $id)->exists();
        if (!$exists) {
            return back()->withErrors(['message' => 'Tiêu chí không tồn tại.']);
        }

        DB::table('tieu_chi')
            ->where('id', $id)
            ->update([
                'ten_tieu_chi' => $request->ten_tieu_chi,
                'diem_toi_da' => $request->diem_toi_da,
            ]);

        return back()->with('success', 'Cập nhật tiêu chí rèn luyện thành công!');
    }
}
