<?php

namespace App\Http\Controllers;

use App\Models\SinhVien;
use App\Models\Lop;
use App\Models\SuKien;
use App\Models\TieuChi;
use App\Models\HeDaoTao;
use App\Models\Khoa;
use App\Models\PhieuDanhGia;
use App\Models\YeuCauCongDiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebViewController extends Controller
{
    /**
     * Render the student dashboard.
     */
    public function studentDashboard()
    {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;

        if (!$sinhVien) {
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Tài khoản của bạn không có thông tin sinh viên liên kết.']);
        }

        // Eager-load relations including nguoiDung for email display
        $sinhVien = SinhVien::with(['lop.heDaoTao', 'lop.nganh.khoa', 'nguoiDung'])->findOrFail($sinhVien->id);

        // Get or create evaluation period details
        $kyDanhGia = DB::table('ky_danh_gia')->first();
        if (!$kyDanhGia) {
            return "Chưa có kỳ đánh giá nào được tạo bởi Phòng CTSV.";
        }

        // Get or create evaluation sheet
        $phieu = PhieuDanhGia::firstOrCreate(
            ['sinh_vien_id' => $sinhVien->id, 'ky_danh_gia_id' => $kyDanhGia->id],
            ['trang_thai' => 'chua_lam']
        );

        // Fetch criteria list
        $criteria = TieuChi::where('bo_tieu_chi_id', $kyDanhGia->bo_tieu_chi_id)
            ->orderBy('thu_tu')
            ->get();

        // Fetch events
        $events = SuKien::where('trang_thai_duyet', 'da_duyet')
            ->where('trang_thai', 'hoat_dong')
            ->get();

        // Fetch claims
        $claims = YeuCauCongDiem::where('sinh_vien_id', $sinhVien->id)
            ->with(['tieuChi'])
            ->latest('ngay_gui')
            ->get();

        // Fetch attendances
        $attendances = \App\Models\DiemDanhSuKien::where('sinh_vien_id', $sinhVien->id)
            ->with(['suKien'])
            ->latest('thoi_gian_diem_danh')
            ->get();

        return view('student.dashboard', compact('sinhVien', 'phieu', 'criteria', 'events', 'claims', 'kyDanhGia', 'attendances'));
    }

    /**
     * Render the Class Monitor (Ban cán sự) dashboard.
     */
    public function monitorDashboard()
    {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;

        if (!$sinhVien) {
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Tài khoản không thuộc cấu trúc lớp học.']);
        }

        $lop = Lop::findOrFail($sinhVien->lop_id);

        // Fetch students in the class with their sheets
        $sinhViens = SinhVien::where('lop_id', $lop->id)
            ->with(['phieuDanhGias' => function($q) {
                $q->latest('id');
            }])
            ->get();

        // Fetch claims pending class approval for this class members
        $claims = YeuCauCongDiem::where('trang_thai', 'cho_lop_duyet')
            ->whereIn('sinh_vien_id', $sinhViens->pluck('id'))
            ->with(['sinhVien', 'tieuChi'])
            ->get();

        $kyDanhGia = DB::table('ky_danh_gia')->first();

        return view('monitor.dashboard', compact('lop', 'sinhViens', 'claims', 'kyDanhGia'));
    }

    /**
     * Render the BTC (Event Organizer) dashboard.
     */
    public function btcDashboard()
    {
        $user = Auth::user();

        // Fetch criteria list
        $criteria = TieuChi::where('trang_thai', 'hoat_dong')
            ->where('cap_do', '>', 1)
            ->get();

        // Fetch education systems & faculties
        $heDaoTaos = HeDaoTao::where('trang_thai', 'hoat_dong')->get();
        $khoas = Khoa::where('trang_thai', 'hoat_dong')->get();

        // Fetch events created by BTC
        $events = SuKien::where('nguoi_tao_id', $user->id)->latest('ngay_tao')->get();

        return view('btc.dashboard', compact('criteria', 'heDaoTaos', 'khoas', 'events'));
    }

    /**
     * Render the Admin Dashboard.
     */
    public function adminDashboard()
    {
        $users = \App\Models\NguoiDung::with(['vaiTros', 'sinhVien.lop', 'nhanSu.donVi'])->get();
        $lops = Lop::with(['nganh', 'heDaoTao'])->get();
        $donVis = \App\Models\DonVi::all();
        $vaiTros = DB::table('vai_tro')->get();

        $nganhs = \App\Models\Nganh::all();
        $heDaoTaos = \App\Models\HeDaoTao::all();
        $monHocs = \App\Models\MonHoc::all();
        $namHocs = \App\Models\NamHoc::all();
        $sinhViens = \App\Models\SinhVien::orderBy('ho_ten')->get();
        $giangViens = \App\Models\NhanSu::whereHas('nguoiDung.vaiTros', function ($q) {
            $q->where('ma_vai_tro', 'giang_vien');
        })->orderBy('ho_ten')->get();

        // Load data for Tab 5 and Tab 6
        $boTieuChis = \App\Models\BoTieuChi::all();
        $kyDanhGias = \App\Models\KyDanhGia::with(['namHoc', 'boTieuChi'])->latest('id')->get();
        $tieuChis = \App\Models\TieuChi::with(['boTieuChi', 'tieuChiCha'])->orderBy('thu_tu')->get();

        return view('admin.dashboard', compact(
            'users', 'lops', 'donVis', 'vaiTros', 'nganhs', 'heDaoTaos', 
            'monHocs', 'namHocs', 'sinhViens', 'giangViens',
            'boTieuChis', 'kyDanhGias', 'tieuChis'
        ));
    }

    /**
     * Render the Teacher (Giảng viên) dashboard.
     */
    public function teacherDashboard()
    {
        $user = Auth::user();
        $nhanSu = $user->nhanSu;

        if (!$nhanSu) {
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Tài khoản không phải là nhân sự giảng viên.']);
        }

        // Fetch course sections taught by this teacher
        $lopHocPhans = \App\Models\LopHocPhan::where('nhan_su_id', $nhanSu->id)
            ->with(['monHoc'])
            ->get();

        // Get class assignments (Advisor / Cố vấn)
        $classIds = DB::table('phan_cong_co_van')
            ->where('nhan_su_id', $nhanSu->id)
            ->where('trang_thai', 'hoat_dong')
            ->pluck('lop_id')
            ->toArray();

        $lops = Lop::whereIn('id', $classIds)->get();

        // Get evaluation period
        $kyDanhGia = DB::table('ky_danh_gia')->first();
        if (!$kyDanhGia) {
            return "Chưa có kỳ đánh giá nào được tạo bởi Phòng CTSV.";
        }

        $sinhViens = collect();
        $claims = collect();

        // Fetch students and claims in advisor classes (only if advisor)
        if (count($classIds) > 0) {
            $sinhViens = SinhVien::whereIn('lop_id', $classIds)
                ->with(['lop', 'phieuDanhGias' => function($q) use ($kyDanhGia) {
                    $q->where('ky_danh_gia_id', $kyDanhGia->id);
                }, 'nguoiDung'])
                ->get()
                ->map(function ($sv) {
                    // Check if this student is a Class Monitor (ban_can_su_lop) in this class
                    $sv->is_monitor = DB::table('nguoi_dung_vai_tro')
                        ->join('vai_tro', 'nguoi_dung_vai_tro.vai_tro_id', '=', 'vai_tro.id')
                        ->where('nguoi_dung_vai_tro.nguoi_dung_id', $sv->nguoi_dung_id)
                        ->where('vai_tro.ma_vai_tro', 'ban_can_su_lop')
                        ->where('nguoi_dung_vai_tro.pham_vi_id', $sv->lop_id)
                        ->exists();
                    return $sv;
                });

            $claims = YeuCauCongDiem::where('trang_thai', 'cho_covan_duyet')
                ->whereIn('sinh_vien_id', $sinhViens->pluck('id'))
                ->with(['sinhVien', 'tieuChi'])
                ->get();
        }

        return view('teacher.dashboard', compact('lopHocPhans', 'lops', 'sinhViens', 'claims', 'kyDanhGia'));
    }

    /**
     * Advisor appoints/dismisses Class Monitor (BCS).
     */
    public function appointMonitor(Request $request)
    {
        $request->validate([
            'sinh_vien_id' => 'required|exists:sinh_vien,id',
            'lop_id' => 'required|exists:lop,id',
            'action' => 'required|in:appoint,dismiss',
        ]);

        $user = Auth::user();
        $nhanSu = $user->nhanSu;

        if (!$nhanSu) {
            return back()->withErrors(['message' => 'Bạn không phải là giảng viên.']);
        }

        // Verify advisor assignment for this class
        $isAdvisor = DB::table('phan_cong_co_van')
            ->where('nhan_su_id', $nhanSu->id)
            ->where('lop_id', $request->lop_id)
            ->where('trang_thai', 'hoat_dong')
            ->exists();

        if (!$isAdvisor) {
            return back()->withErrors(['message' => 'Bạn không phải là Cố vấn học tập được phân công của lớp này.']);
        }

        $student = SinhVien::findOrFail($request->sinh_vien_id);
        $roleBcsId = DB::table('vai_tro')->where('ma_vai_tro', 'ban_can_su_lop')->value('id');

        if ($request->action === 'appoint') {
            // Count current monitors in class
            $currentMonitorsCount = DB::table('nguoi_dung_vai_tro')
                ->where('vai_tro_id', $roleBcsId)
                ->where('loai_pham_vi', 'lop')
                ->where('pham_vi_id', $request->lop_id)
                ->where('trang_thai', 'hoat_dong')
                ->count();

            if ($currentMonitorsCount >= 3) {
                return back()->withErrors(['message' => 'Lớp sinh hoạt này đã có tối đa 3 Ban cán sự.']);
            }

            // Assign role
            DB::table('nguoi_dung_vai_tro')->updateOrInsert(
                [
                    'nguoi_dung_id' => $student->nguoi_dung_id,
                    'vai_tro_id' => $roleBcsId,
                    'loai_pham_vi' => 'lop',
                    'pham_vi_id' => $request->lop_id,
                ],
                [
                    'trang_thai' => 'hoat_dong',
                ]
            );

            // Update sinh_vien_vai_tro_lop
            DB::table('sinh_vien_vai_tro_lop')->updateOrInsert(
                [
                    'sinh_vien_id' => $student->id,
                    'lop_id' => $request->lop_id,
                ],
                [
                    'vai_tro_lop' => 'Ban cán sự',
                    'trang_thai' => 'hoat_dong',
                ]
            );

            return back()->with('success', 'Bổ nhiệm Ban cán sự lớp thành công!');
        } else {
            // Dismiss role
            DB::table('nguoi_dung_vai_tro')
                ->where('nguoi_dung_id', $student->nguoi_dung_id)
                ->where('vai_tro_id', $roleBcsId)
                ->where('loai_pham_vi', 'lop')
                ->where('pham_vi_id', $request->lop_id)
                ->delete();

            // Set inactive in sinh_vien_vai_tro_lop
            DB::table('sinh_vien_vai_tro_lop')
                ->where('sinh_vien_id', $student->id)
                ->where('lop_id', $request->lop_id)
                ->update(['trang_thai' => 'ngung_hoat_dong']);

            return back()->with('success', 'Bãi nhiệm Ban cán sự lớp thành công!');
        }
    }

    /**
     * Render the Phòng CTSV dashboard.
     */
    public function pctsvDashboard()
    {
        $user = Auth::user();

        // 1. Fetch all events for management/overview
        $events = SuKien::with(['donViToChuc', 'tieuChi'])->latest('ngay_tao')->get();

        // 2. Fetch claims pending final PCTSV approval
        $pendingClaims = YeuCauCongDiem::where('trang_thai', 'cho_pctsv_duyet')->with(['sinhVien', 'tieuChi'])->latest('ngay_gui')->get();

        // 3. Fetch all evaluation sheets pending final locking
        $pendingSheets = PhieuDanhGia::where('trang_thai', 'cho_pctsv_duyet')->with(['sinhVien.lop'])->latest('id')->get();

        // 4. Fetch list of all classes for monitoring overview
        $lops = Lop::with(['nganh.khoa', 'heDaoTao'])->get();

        $kyDanhGia = DB::table('ky_danh_gia')->first();

        return view('pctsv.dashboard', compact('events', 'pendingClaims', 'pendingSheets', 'lops', 'kyDanhGia'));
    }

    /**
     * View detailed evaluation sheet for monitoring or approval.
     */
    public function reviewSheet($sheetId)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        $phieu = PhieuDanhGia::with(['sinhVien.lop.nganh.khoa', 'sinhVien.nguoiDung', 'kyDanhGia', 'chiTiets.tieuChi'])->findOrFail($sheetId);
        $sinhVien = $phieu->sinhVien;

        // Access control check
        $canAccess = false;

        if (in_array('admin_he_thong', $roleCodes) || in_array('phong_ctsv', $roleCodes)) {
            $canAccess = true;
        } elseif (in_array('giang_vien', $roleCodes)) {
            // Check if advisor of the class
            $isAdvisor = DB::table('phan_cong_co_van')
                ->join('nhan_su', 'phan_cong_co_van.nhan_su_id', '=', 'nhan_su.id')
                ->where('nhan_su.nguoi_dung_id', $user->id)
                ->where('phan_cong_co_van.lop_id', $sinhVien->lop_id)
                ->exists();
            
            // Or if teacher of a course section they belong to
            $isTeacher = DB::table('sinh_vien_lop_hoc_phan')
                ->join('lop_hoc_phan', 'sinh_vien_lop_hoc_phan.lop_hoc_phan_id', '=', 'lop_hoc_phan.id')
                ->join('nhan_su', 'lop_hoc_phan.nhan_su_id', '=', 'nhan_su.id')
                ->where('sinh_vien_lop_hoc_phan.sinh_vien_id', $sinhVien->id)
                ->where('nhan_su.nguoi_dung_id', $user->id)
                ->exists();

            if ($isAdvisor || $isTeacher) {
                $canAccess = true;
            }
        } elseif (in_array('ban_can_su_lop', $roleCodes)) {
            // Class monitor must be in the same class
            $bcsStudent = $user->sinhVien;
            if ($bcsStudent && $bcsStudent->lop_id === $sinhVien->lop_id) {
                $canAccess = true;
            }
        } elseif (in_array('sinh_vien', $roleCodes)) {
            // Student can only access their own sheet
            $student = $user->sinhVien;
            if ($student && $student->id === $sinhVien->id) {
                $canAccess = true;
            }
        }

        if (!$canAccess) {
            abort(403, 'Bạn không có quyền truy cập phiếu điểm này.');
        }

        // Fetch criteria list for the period
        $criteria = TieuChi::where('bo_tieu_chi_id', $phieu->kyDanhGia->bo_tieu_chi_id)
            ->orderBy('thu_tu')
            ->get();

        // Determine user role context and action permission
        $role = 'guest';
        if (in_array('admin_he_thong', $roleCodes) || in_array('phong_ctsv', $roleCodes)) {
            if ($phieu->trang_thai === 'cho_pctsv_duyet') {
                $role = 'pctsv';
            }
        } elseif (in_array('giang_vien', $roleCodes)) {
            $isAdvisor = DB::table('phan_cong_co_van')
                ->join('nhan_su', 'phan_cong_co_van.nhan_su_id', '=', 'nhan_su.id')
                ->where('nhan_su.nguoi_dung_id', $user->id)
                ->where('phan_cong_co_van.lop_id', $sinhVien->lop_id)
                ->exists();
            if ($isAdvisor && $phieu->trang_thai === 'cho_covan_duyet') {
                $role = 'advisor';
            }
        } elseif (in_array('ban_can_su_lop', $roleCodes)) {
            $bcsStudent = $user->sinhVien;
            if ($bcsStudent && $bcsStudent->lop_id === $sinhVien->lop_id && $phieu->trang_thai === 'cho_lop_duyet') {
                $role = 'monitor';
            }
        }

        return view('shared.review-sheet', compact('phieu', 'criteria', 'role'));
    }
}
