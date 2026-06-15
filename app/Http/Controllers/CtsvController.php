<?php

namespace App\Http\Controllers;

use App\Models\CauHinhXepLoai;
use App\Models\DotDanhGia;
use App\Models\DuyetDiemCuoiCung;
use App\Models\GiaHanThoiGian;
use App\Models\KhieuNai;
use App\Models\Khoa;
use App\Models\KhoaKetQua;
use App\Models\LichSuDuyetPhieu;
use App\Models\LichSuThayDoiDiem;
use App\Models\LichSuXuLyKhieuNai;
use App\Models\MinhChung;
use App\Models\MoDongDot;
use App\Models\PhieuDanhGia;
use App\Models\ThongBao;
use App\Services\PhieuDanhGiaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CtsvController extends Controller
{
    public function __construct(private PhieuDanhGiaService $phieuService) {}

    // ──────────────────────────────────────────────────────────
    // DASHBOARD
    // ──────────────────────────────────────────────────────────

    public function dashboard()
    {
        $dotDangMo = DotDanhGia::where('trang_thai', 'Đang mở')->first();

        $stats = [
            'tong_phieu' => PhieuDanhGia::count(),
            'cho_cv_duyet' => PhieuDanhGia::where('trang_thai', 'Đã nộp')->count(),
            'cho_ctsv_duyet' => PhieuDanhGia::where('trang_thai', 'CV đã duyệt')->count(),
            'da_khoa' => PhieuDanhGia::where('trang_thai', 'Đã khóa')->count(),
            'mc_cho_duyet' => MinhChung::where('trang_thai', 'Chờ duyệt')->count(),
            'kn_cho_xu_ly' => KhieuNai::where('trang_thai', 'Chờ xử lý')->count(),
        ];

        $dotDanhGias = DotDanhGia::latest()->limit(5)->get();

        return view('ctsv.dashboard', compact('stats', 'dotDangMo', 'dotDanhGias'));
    }

    // ──────────────────────────────────────────────────────────
    // ĐỢT ĐÁNH GIÁ
    // ──────────────────────────────────────────────────────────

    public function dotIndex()
    {
        $dots = DotDanhGia::with('quyTac', 'createdBy')->latest()->paginate(15);

        return view('ctsv.dot.index', compact('dots'));
    }

    public function toggleDot(Request $request, int $dotId)
    {
        $dot = DotDanhGia::findOrFail($dotId);
        $action = $request->hanh_dong; // Mo | Dong | Khoa

        $newStatus = match ($action) {
            'Mo' => 'Đang mở',
            'Dong' => 'Đã đóng',
            'Khoa' => 'Đã khóa',
            default => abort(422),
        };

        $dot->update(['trang_thai' => $newStatus]);

        MoDongDot::create([
            'dot_id' => $dot->id,
            'doi_tuong' => 'Tất cả',
            'hanh_dong' => $action === 'Mo' ? 'Mở' : 'Đóng',
            'ghi_chu' => $request->ghi_chu,
            'thuc_hien_boi' => Auth::id(),
        ]);

        return back()->with('success', "Đã cập nhật trạng thái đợt: {$newStatus}");
    }

    public function giaHan(Request $request, int $dotId)
    {
        $request->validate([
            'doi_tuong' => 'required|in:Khoa,Lớp,Sinh viên',
            'ngay_gia_han' => 'required|date|after:today',
            'ly_do' => 'nullable|string',
        ]);

        GiaHanThoiGian::create([
            'dot_id' => $dotId,
            'doi_tuong' => $request->doi_tuong,
            'khoa_id' => $request->khoa_id,
            'lop_id' => $request->lop_id,
            'sv_id' => $request->sv_id,
            'ngay_gia_han' => $request->ngay_gia_han,
            'ly_do' => $request->ly_do,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Gia hạn thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // PHIẾU ĐÁNH GIÁ
    // ──────────────────────────────────────────────────────────

    public function phieuIndex(Request $request)
    {
        $query = PhieuDanhGia::with('sinhVien.lop', 'dot')
            ->when($request->dot_id, fn ($q) => $q->where('dot_id', $request->dot_id))
            ->when($request->trang_thai, fn ($q) => $q->where('trang_thai', $request->trang_thai))
            ->when($request->search, fn ($q) => $q->whereHas('sinhVien', fn ($s) => $s->where('ho_ten', 'like', "%{$request->search}%")
                ->orWhere('ma_sv', 'like', "%{$request->search}%")
            ));

        $phieus = $query->latest()->paginate(20)->withQueryString();
        $dots = DotDanhGia::latest()->get();
        $statuses = ['Chưa nộp', 'Đã nộp', 'CV đã duyệt', 'CTSV đã duyệt', 'Đã khóa'];

        return view('ctsv.phieu.index', compact('phieus', 'dots', 'statuses'));
    }

    public function phieuShow(int $id)
    {
        $phieu = PhieuDanhGia::with([
            'sinhVien.lop.khoa',
            'dot.quyTac',
            'chiTiets.tieuChi.boTieuChi',
            'minhChungs.tieuChi',
            'khieuNais',
            'cvDuyetBoi',
            'ctsvDuyetBoi',
        ])->findOrFail($id);

        return view('ctsv.phieu.show', compact('phieu'));
    }

    public function duyet(Request $request, int $id)
    {
        $phieu = PhieuDanhGia::with('dot.quyTac', 'dot.hocKy.namHoc')->findOrFail($id);

        if ($phieu->trang_thai !== 'CV đã duyệt') {
            return back()->withErrors(['msg' => 'Phiếu chưa được cố vấn duyệt.']);
        }

        $request->validate(['ghi_chu_ctsv' => 'nullable|string|max:2000']);

        DB::transaction(function () use ($phieu, $request) {
            // Chốt diem_cuoi từ diem_cv (hoặc diem_sv nếu CV chưa chấm)
            $chiTiets = $phieu->chiTiets;
            $total = 0;

            foreach ($chiTiets as $ct) {
                $diemCuoi = $ct->diem_cv ?? $ct->diem_sv ?? 0;
                $oldScore = $ct->diem_cuoi;
                $ct->update(['diem_cuoi' => $diemCuoi]);
                LichSuThayDoiDiem::create([
                    'phieu_id' => $phieu->id,
                    'chi_tiet_id' => $ct->id,
                    'tieu_chi_id' => $ct->tc_id,
                    'nguoi_sua_id' => Auth::id(),
                    'vai_tro_sua' => 'CTSV',
                    'diem_truoc' => $oldScore,
                    'diem_sau' => $diemCuoi,
                    'ly_do' => $request->ghi_chu_ctsv,
                ]);
                $total += $diemCuoi;
            }

            $total = min(100, $total);
            $xepLoaiTuDong = $this->xepLoaiTheoNamHoc($phieu, $total);
            $xepLoai = $xepLoaiTuDong ?? $this->phieuService->xepLoai($phieu, $total);

            $phieu->update([
                'tong_diem_cuoi' => $total,
                'xep_loai' => $xepLoai,
                'xep_loai_tu_dong' => $xepLoaiTuDong,
                'trang_thai' => 'CTSV đã duyệt',
                'trang_thai_quy_trinh' => 'CTSV đã chốt',
                'ngay_ctsv_duyet' => now(),
                'ngay_ctsv_chot' => now(),
                'ctsv_duyet_boi' => Auth::id(),
                'ctsv_chot_id' => Auth::id(),
                'ghi_chu_ctsv' => $request->ghi_chu_ctsv,
            ]);

            // Ghi lịch sử duyệt
            DuyetDiemCuoiCung::create([
                'phieu_id' => $phieu->id,
                'diem_truoc' => $phieu->tong_diem_cv,
                'diem_sau' => $total,
                'xep_loai_truoc' => null,
                'xep_loai_sau' => $xepLoai,
                'duyet_boi' => Auth::id(),
            ]);

            LichSuDuyetPhieu::create([
                'phieu_id' => $phieu->id,
                'nguoi_duyet_id' => Auth::id(),
                'cap_duyet' => 'CTSV chốt',
                'hanh_dong' => 'Chốt',
                'ghi_chu' => $request->ghi_chu_ctsv,
            ]);
        });

        return back()->with('success', 'Đã duyệt và chốt điểm phiếu rèn luyện.');
    }

    public function khoaKetQua(Request $request, int $dotId)
    {
        $request->validate([
            'doi_tuong' => 'required|in:Tất cả,Khoa,Lớp',
            'ghi_chu' => 'nullable|string',
        ]);

        $dot = DotDanhGia::findOrFail($dotId);

        // Khóa toàn bộ phiếu đã duyệt CTSV
        $query = PhieuDanhGia::where('dot_id', $dotId)
            ->where('trang_thai', 'CTSV đã duyệt');

        if ($request->doi_tuong === 'Khoa' && $request->khoa_id) {
            $query->whereHas('sinhVien', fn ($q) => $q->where('khoa_id', $request->khoa_id));
        } elseif ($request->doi_tuong === 'Lớp' && $request->lop_id) {
            $query->whereHas('sinhVien', fn ($q) => $q->where('lop_id', $request->lop_id));
        }

        $query->update([
            'trang_thai' => 'Đã khóa',
            'trang_thai_quy_trinh' => 'Đã khóa',
            'da_khoa' => true,
            'khoa_luc' => now(),
            'khoa_boi' => Auth::id(),
        ]);

        KhoaKetQua::create([
            'dot_id' => $dotId,
            'doi_tuong' => $request->doi_tuong,
            'khoa_id' => $request->khoa_id,
            'lop_id' => $request->lop_id,
            'ghi_chu' => $request->ghi_chu,
            'khoa_boi' => Auth::id(),
        ]);

        return back()->with('success', 'Đã khóa kết quả điểm rèn luyện.');
    }

    // ──────────────────────────────────────────────────────────
    // MINH CHỨNG
    // ──────────────────────────────────────────────────────────

    public function minhChungIndex(Request $request)
    {
        $mcs = MinhChung::with('phieu.sinhVien', 'tieuChi', 'duyetBoi')
            ->when($request->trang_thai, fn ($q) => $q->where('trang_thai', $request->trang_thai))
            ->latest()->paginate(20)->withQueryString();

        return view('ctsv.minh_chung.index', compact('mcs'));
    }

    public function duyetMinhChung(Request $request, int $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:Hợp lệ,Không hợp lệ',
            'ghi_chu_duyet' => 'nullable|string|max:1000',
            'ly_do_tu_choi' => 'nullable|string|max:2000',
        ]);

        $minhChung = MinhChung::with('phieu.sinhVien')->findOrFail($id);
        $minhChung->update([
            'trang_thai' => $request->trang_thai,
            'duyet_boi' => Auth::id(),
            'ngay_duyet' => now(),
            'ghi_chu_duyet' => $request->ghi_chu_duyet,
            'ly_do_tu_choi' => $request->ly_do_tu_choi,
        ]);

        ThongBao::create([
            'tieu_de' => 'Minh chung da duoc xu ly',
            'noi_dung' => "Minh chung {$minhChung->ten_goc} co trang thai: {$request->trang_thai}.",
            'loai' => 'Khác',
            'phieu_id' => $minhChung->phieu_id,
            'muc_do' => $request->trang_thai === 'Không hợp lệ' ? 'Quan trong' : 'Thuong',
            'doi_tuong_nhan' => 'Role',
            'role_nhan' => 'SV',
            'gui_boi' => Auth::id(),
            'ngay_gui' => now(),
            'tu_dong' => true,
        ]);

        return back()->with('success', 'Đã duyệt minh chứng.');
    }

    // ──────────────────────────────────────────────────────────
    // KHIẾU NẠI
    // ──────────────────────────────────────────────────────────

    public function khieuNaiIndex(Request $request)
    {
        $kns = KhieuNai::with('sinhVien', 'phieu.dot', 'tieuChi', 'xuLyBoi')
            ->when($request->trang_thai, fn ($q) => $q->where('trang_thai', $request->trang_thai))
            ->latest()->paginate(20)->withQueryString();

        return view('ctsv.khieu_nai.index', compact('kns'));
    }

    public function xuLyKhieuNai(Request $request, int $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:Đang xử lý,Đã giải quyết,Từ chối',
            'ket_qua_xu_ly' => 'nullable|string|max:3000',
        ]);

        $khieuNai = KhieuNai::findOrFail($id);
        $oldStatus = $khieuNai->trang_thai;
        $khieuNai->update([
            'trang_thai' => $request->trang_thai,
            'ket_qua_xu_ly' => $request->ket_qua_xu_ly,
            'xu_ly_boi' => Auth::id(),
            'ngay_xu_ly' => now(),
        ]);

        LichSuXuLyKhieuNai::create([
            'khieu_nai_id' => $khieuNai->id,
            'nguoi_xu_ly_id' => Auth::id(),
            'trang_thai_truoc' => $oldStatus,
            'trang_thai_sau' => $request->trang_thai,
            'noi_dung_xu_ly' => $request->ket_qua_xu_ly,
            'diem_truoc' => $khieuNai->phieu?->tong_diem_cuoi,
            'diem_sau' => $khieuNai->diem_de_nghi,
        ]);

        ThongBao::create([
            'tieu_de' => 'Khieu nai da duoc cap nhat',
            'noi_dung' => "Khieu nai cua ban co trang thai: {$request->trang_thai}.",
            'loai' => 'Khác',
            'phieu_id' => $khieuNai->phieu_id,
            'khieu_nai_id' => $khieuNai->id,
            'muc_do' => 'Quan trong',
            'doi_tuong_nhan' => 'Role',
            'role_nhan' => 'SV',
            'gui_boi' => Auth::id(),
            'ngay_gui' => now(),
            'tu_dong' => true,
        ]);

        return back()->with('success', 'Đã xử lý khiếu nại.');
    }

    // ──────────────────────────────────────────────────────────
    // BÁO CÁO
    // ──────────────────────────────────────────────────────────

    private function xepLoaiTheoNamHoc(PhieuDanhGia $phieu, float $diem): ?string
    {
        $namHocId = $phieu->dot?->hocKy?->nam_hoc_id;

        if (! $namHocId) {
            return null;
        }

        return CauHinhXepLoai::where('nam_hoc_id', $namHocId)
            ->where('diem_tu', '<=', $diem)
            ->where('diem_den', '>=', $diem)
            ->value('xep_loai');
    }

    public function baoCao(Request $request)
    {
        $dots = DotDanhGia::latest()->get();
        $khoas = Khoa::where('trang_thai', true)->get();

        $dotId = $request->dot_id ?? $dots->first()?->id;

        $stats = [];
        if ($dotId) {
            $stats = DB::table('phieu_danh_gia')
                ->join('sinh_vien', 'phieu_danh_gia.sv_id', '=', 'sinh_vien.id')
                ->join('lop', 'sinh_vien.lop_id', '=', 'lop.id')
                ->join('khoa', 'sinh_vien.khoa_id', '=', 'khoa.id')
                ->where('phieu_danh_gia.dot_id', $dotId)
                ->select(
                    'khoa.ten_khoa',
                    DB::raw('COUNT(*) as tong_phieu'),
                    DB::raw("SUM(CASE WHEN xep_loai='Xuất sắc' THEN 1 ELSE 0 END) as xuat_sac"),
                    DB::raw("SUM(CASE WHEN xep_loai='Tốt' THEN 1 ELSE 0 END) as tot"),
                    DB::raw("SUM(CASE WHEN xep_loai='Khá' THEN 1 ELSE 0 END) as kha"),
                    DB::raw("SUM(CASE WHEN xep_loai='Trung bình' THEN 1 ELSE 0 END) as trung_binh"),
                    DB::raw("SUM(CASE WHEN xep_loai='Yếu' THEN 1 ELSE 0 END) as yeu"),
                    DB::raw('AVG(tong_diem_cuoi) as tb_diem'),
                )
                ->groupBy('khoa.id', 'khoa.ten_khoa')
                ->get();
        }

        return view('ctsv.bao_cao.index', compact('dots', 'khoas', 'stats', 'dotId'));
    }
}
