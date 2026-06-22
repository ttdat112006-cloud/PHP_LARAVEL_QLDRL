<?php

namespace App\Http\Controllers;

use App\Models\CauHinhXepLoai;
use App\Models\DotDanhGia;
use App\Models\LichSuDuyetPhieu;
use App\Models\LichSuKhoaMoKetQua;
use App\Models\NamHoc;
use App\Models\PhieuDanhGia;
use App\Models\ThoiGianKhieuNai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrungCapFeatureController extends Controller
{
    public function cauHinhXepLoaiIndex()
    {
        $namHocs = NamHoc::latest()->get();
        $configs = CauHinhXepLoai::with('namHoc')->latest()->paginate(20);

        return view('admin.xep_loai.index', compact('namHocs', 'configs'));
    }

    public function storeCauHinhXepLoai(Request $request)
    {
        $data = $request->validate([
            'nam_hoc_id' => 'required|exists:nam_hoc,id',
            'xep_loai' => 'required|string|max:50',
            'diem_tu' => 'required|numeric|min:0|max:100',
            'diem_den' => 'required|numeric|min:0|max:100|gte:diem_tu',
            'ghi_chu' => 'nullable|string|max:1000',
        ]);

        CauHinhXepLoai::updateOrCreate(
            ['nam_hoc_id' => $data['nam_hoc_id'], 'xep_loai' => $data['xep_loai']],
            $data
        );

        return back()->with('success', 'Da luu cau hinh xep loai.');
    }

    public function thoiGianKhieuNaiIndex()
    {
        $dots = DotDanhGia::with('hocKy')->latest()->get();
        $windows = ThoiGianKhieuNai::with('dot')->latest()->paginate(20);

        return view('ctsv.khieu_nai.thoi_gian', compact('dots', 'windows'));
    }

    public function storeThoiGianKhieuNai(Request $request)
    {
        $data = $request->validate([
            'dot_id' => 'required|exists:dot_danh_gia,id',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau',
            'ghi_chu' => 'nullable|string|max:1000',
        ]);

        $dot = DotDanhGia::findOrFail($data['dot_id']);
        ThoiGianKhieuNai::create($data + [
            'hoc_ky_id' => $dot->hoc_ky_id,
            'trang_thai' => now()->between($data['ngay_bat_dau'], $data['ngay_ket_thuc']) ? 'Đang mở' : 'Chưa mở',
            'tao_boi' => Auth::id(),
        ]);

        return back()->with('success', 'Da tao thoi gian khieu nai.');
    }

    public function banCanSuXacNhan(Request $request, int $id)
    {
        $phieu = PhieuDanhGia::findOrFail($id);

        if ($phieu->da_khoa) {
            return back()->withErrors(['msg' => 'Phieu da khoa, khong the xac nhan.']);
        }

        if (! $phieu->choBanCanSuDuyet()) {
            return back()->withErrors(['msg' => 'Phieu khong o trang thai cho ban can su xac nhan.']);
        }

        $phieu->update([
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_CHO_CV_DUYET,
            'ban_can_su_id' => Auth::id(),
            'ngay_bcs_xac_nhan' => now(),
        ]);

        $this->logDuyet($phieu, 'Ban cán sự xác nhận', 'Xác nhận', $request->ghi_chu);

        return back()->with('success', 'Da xac nhan phieu cap ban can su.');
    }

    public function khoaPhieu(Request $request, int $id)
    {
        $request->validate(['ly_do' => 'nullable|string|max:1000']);
        $phieu = PhieuDanhGia::findOrFail($id);

        if ($phieu->trang_thai !== PhieuDanhGia::TRANG_THAI_CTSV_DUYET) {
            return back()->withErrors(['msg' => 'Chỉ được khóa phiếu đã được CTSV chốt điểm.']);
        }

        $hasPendingItems = $phieu->minhChungs()->whereIn('trang_thai_xu_ly', ['Chờ duyệt', 'Cần bổ sung'])->exists()
            || $phieu->khieuNais()->whereIn('trang_thai', ['Chờ xử lý', 'Đang xử lý'])->exists()
            || DB::table('su_kien_diem_cong_sinh_vien')->where('phieu_id', $phieu->id)->where('trang_thai', 'Chờ CTSV duyệt')->exists();

        if ($hasPendingItems) {
            return back()->withErrors(['msg' => 'Phiếu còn hồ sơ đang chờ xử lý nên chưa thể khóa.']);
        }

        $phieu->update([
            'da_khoa' => true,
            'trang_thai' => PhieuDanhGia::TRANG_THAI_DA_KHOA,
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_DA_KHOA,
            'khoa_luc' => now(),
            'khoa_boi' => Auth::id(),
        ]);

        LichSuKhoaMoKetQua::create([
            'phieu_id' => $phieu->id,
            'dot_id' => $phieu->dot_id,
            'hanh_dong' => 'Khóa',
            'thuc_hien_boi' => Auth::id(),
            'ly_do' => $request->ly_do,
        ]);

        return back()->with('success', 'Da khoa ket qua phieu.');
    }

    public function moKhoaPhieu(Request $request, int $id)
    {
        $request->validate(['ly_do' => 'required|string|max:1000']);
        $phieu = PhieuDanhGia::findOrFail($id);

        $phieu->update([
            'da_khoa' => false,
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_TRA_VE_CHINH_SUA,
            'mo_khoa_luc' => now(),
            'mo_khoa_boi' => Auth::id(),
            'ly_do_mo_khoa' => $request->ly_do,
        ]);

        LichSuKhoaMoKetQua::create([
            'phieu_id' => $phieu->id,
            'dot_id' => $phieu->dot_id,
            'hanh_dong' => 'Mở khóa',
            'thuc_hien_boi' => Auth::id(),
            'ly_do' => $request->ly_do,
        ]);

        $this->logDuyet($phieu, 'Trả về chỉnh sửa', 'Trả về', $request->ly_do);

        return back()->with('success', 'Da mo khoa phieu.');
    }

    private function logDuyet(PhieuDanhGia $phieu, string $capDuyet, string $hanhDong, ?string $ghiChu = null): void
    {
        LichSuDuyetPhieu::create([
            'phieu_id' => $phieu->id,
            'nguoi_duyet_id' => Auth::id(),
            'cap_duyet' => $capDuyet,
            'hanh_dong' => $hanhDong,
            'ghi_chu' => $ghiChu,
        ]);
    }
}
