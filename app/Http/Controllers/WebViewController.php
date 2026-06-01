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
            ->get();

        return view('student.dashboard', compact('sinhVien', 'phieu', 'criteria', 'events', 'claims'));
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

        return view('monitor.dashboard', compact('lop', 'sinhViens', 'claims'));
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
     * Render the Advisor (Cố vấn học tập) dashboard.
     */
    public function advisorDashboard()
    {
        $user = Auth::user();
        $nhanSu = $user->nhanSu;

        if (!$nhanSu) {
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Tài khoản không phải là cố vấn học tập.']);
        }

        // Get class assignments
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

        // Fetch students in advisor classes with their sheets
        $sinhViens = SinhVien::whereIn('lop_id', $classIds)
            ->with(['lop', 'phieuDanhGias' => function($q) use ($kyDanhGia) {
                $q->where('ky_danh_gia_id', $kyDanhGia->id);
            }])
            ->get();

        // Claims pending advisor approval for students of advisor classes
        $claims = YeuCauCongDiem::where('trang_thai', 'cho_covan_duyet')
            ->whereIn('sinh_vien_id', $sinhViens->pluck('id'))
            ->with(['sinhVien', 'tieuChi'])
            ->get();

        return view('advisor.dashboard', compact('lops', 'sinhViens', 'claims', 'kyDanhGia'));
    }

    /**
     * Render the Phòng CTSV dashboard.
     */
    public function pctsvDashboard()
    {
        $user = Auth::user();

        // 1. Fetch events pending approval
        $pendingEvents = SuKien::where('trang_thai_duyet', 'cho_duyet')->with(['donViToChuc', 'tieuChi'])->latest('ngay_tao')->get();

        // 2. Fetch claims pending final PCTSV approval
        $pendingClaims = YeuCauCongDiem::where('trang_thai', 'cho_pctsv_duyet')->with(['sinhVien', 'tieuChi'])->latest('ngay_gui')->get();

        // 3. Fetch all evaluation sheets pending final locking
        $pendingSheets = PhieuDanhGia::where('trang_thai', 'cho_pctsv_duyet')->with(['sinhVien.lop'])->latest('id')->get();

        // 4. Fetch list of all classes for monitoring overview
        $lops = Lop::with(['nganh.khoa', 'heDaoTao'])->get();

        return view('pctsv.dashboard', compact('pendingEvents', 'pendingClaims', 'pendingSheets', 'lops'));
    }

    /**
     * View detailed evaluation sheet for monitoring or approval.
     */
    public function reviewSheet($sheetId)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        $phieu = PhieuDanhGia::with(['sinhVien.lop.nganh.khoa', 'kyDanhGia', 'chiTiets.tieuChi'])->findOrFail($sheetId);

        // Fetch criteria list for the period
        $criteria = TieuChi::where('bo_tieu_chi_id', $phieu->kyDanhGia->bo_tieu_chi_id)
            ->orderBy('thu_tu')
            ->get();

        // Determine user role context
        $role = 'guest';
        if (in_array('admin_he_thong', $roleCodes) || in_array('phong_ctsv', $roleCodes)) {
            $role = 'pctsv';
        } elseif (in_array('co_van_hoc_tap', $roleCodes)) {
            $role = 'advisor';
        } elseif (in_array('ban_can_su_lop', $roleCodes)) {
            $role = 'monitor';
        } elseif (in_array('sinh_vien', $roleCodes)) {
            $role = 'student';
        }

        return view('shared.review-sheet', compact('phieu', 'criteria', 'role'));
    }
}
