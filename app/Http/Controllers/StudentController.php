<?php

namespace App\Http\Controllers;

use App\Models\ChiTietDanhGia;
use App\Models\KhieuNai;
use App\Models\LichSuDuyetPhieu;
use App\Models\MinhChung;
use App\Models\PhieuDanhGia;
use App\Models\SinhVien;
use App\Models\SuKien;
use App\Models\ThoiGianKhieuNai;
use App\Models\ThongBao;
use App\Services\PhieuDanhGiaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function __construct(private PhieuDanhGiaService $phieuService) {}

    // ──────────────────────────────────────────────────────────
    // DASHBOARD
    // ──────────────────────────────────────────────────────────

    public function dashboard()
    {
        $sinhVien = SinhVien::where('user_id', Auth::id())->with('lop.khoa')->firstOrFail();

        $dot = $this->phieuService->getDotDangMo();
        $phieu = $dot ? $this->phieuService->ensurePhieu($dot->id, $sinhVien->id) : null;

        $criteria = collect();
        if ($phieu && $dot) {
            $criteria = DB::table('tieu_chi')
                ->join('bo_tieu_chi', 'tieu_chi.bo_tc_id', '=', 'bo_tieu_chi.id')
                ->leftJoin('diem_toi_da', function ($join) use ($dot) {
                    $join->on('diem_toi_da.tc_id', '=', 'tieu_chi.id')
                        ->where('diem_toi_da.hoc_ky', '=', $dot->hoc_ky);
                })
                ->leftJoin('chi_tiet_danh_gia', function ($join) use ($phieu) {
                    $join->on('chi_tiet_danh_gia.tc_id', '=', 'tieu_chi.id')
                        ->where('chi_tiet_danh_gia.phieu_id', '=', $phieu->id);
                })
                ->where('tieu_chi.trang_thai', true)
                ->select(
                    'tieu_chi.*',
                    'bo_tieu_chi.ten_btc',
                    'bo_tieu_chi.thu_tu as btc_thu_tu',
                    DB::raw('COALESCE(diem_toi_da.diem_max, 10) as diem_max'),
                    'chi_tiet_danh_gia.diem_sv',
                    'chi_tiet_danh_gia.diem_cv',
                    'chi_tiet_danh_gia.diem_cuoi',
                    'chi_tiet_danh_gia.ghi_chu',
                )
                ->orderBy('bo_tieu_chi.thu_tu')
                ->orderBy('tieu_chi.thu_tu')
                ->get()
                ->groupBy('ten_btc');
        }

        $lichSuPhieu = PhieuDanhGia::with('dot')
            ->where('sv_id', $sinhVien->id)
            ->latest()
            ->get();

        $minhChungs = $phieu
            ? MinhChung::with('tieuChi')->where('phieu_id', $phieu->id)->latest()->get()
            : collect();

        $khieuNais = $phieu
            ? KhieuNai::where('phieu_id', $phieu->id)->latest()->get()
            : collect();

        $events = SuKien::with(['clb', 'khoa'])->whereIn('trang_thai', ['Sắp diễn ra', 'Đang diễn ra'])->latest()->get();

        return view('student.dashboard', compact(
            'sinhVien', 'dot', 'phieu',
            'criteria', 'lichSuPhieu',
            'minhChungs', 'khieuNais',
            'events'
        ));
    }

    // ──────────────────────────────────────────────────────────
    // TỰ ĐÁNH GIÁ
    // ──────────────────────────────────────────────────────────

    public function selfEvaluate(Request $request)
    {
        $sinhVien = SinhVien::where('user_id', Auth::id())->firstOrFail();
        $dot = $this->phieuService->getDotDangMo();

        if (! $dot) {
            return back()->withErrors(['msg' => 'Hiện không có đợt đánh giá nào đang mở.']);
        }

        $phieu = $this->phieuService->ensurePhieu($dot->id, $sinhVien->id);

        if ($phieu->trang_thai_quy_trinh === PhieuDanhGia::QUY_TRINH_TRA_VE_CHINH_SUA
            && $phieu->han_bo_sung_phieu && now()->gt($phieu->han_bo_sung_phieu)) {
            return back()->withErrors(['msg' => 'Đã quá hạn bổ sung phiếu.']);
        }

        if (! $this->phieuService->coTheNop($phieu)) {
            return back()->withErrors(['msg' => 'Phiếu đánh giá của bạn đã được nộp và không thể chỉnh sửa.']);
        }

        $request->validate([
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0',
            'ghi_chu_sv' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($request, $phieu, $dot) {
            $total = 0;

            foreach ($request->input('scores', []) as $tcId => $score) {
                $score = (float) ($score ?? 0);

                // Lấy điểm tối đa của tiêu chí trong học kỳ
                $maxDiem = DB::table('diem_toi_da')
                    ->where('tc_id', (int) $tcId)
                    ->where('hoc_ky', $dot->hoc_ky)
                    ->value('diem_max') ?? 10;

                $score = min($score, (float) $maxDiem);
                $total += $score;

                ChiTietDanhGia::updateOrCreate(
                    ['phieu_id' => $phieu->id, 'tc_id' => (int) $tcId],
                    ['diem_sv' => $score, 'ghi_chu' => null]
                );
            }

            $phieu->update([
                'tong_diem_sv' => min(100, $total),
                'ghi_chu_sv' => $request->ghi_chu_sv,
            ]);
        });

        return back()->with('success', 'Đã lưu tự đánh giá.');
    }

    public function nopPhieu(Request $request)
    {
        $sinhVien = SinhVien::where('user_id', Auth::id())->firstOrFail();
        $dot = $this->phieuService->getDotDangMo();

        abort_if(! $dot, 422, 'Không có đợt đánh giá đang mở.');

        $phieu = $this->phieuService->ensurePhieu($dot->id, $sinhVien->id);

        if ($phieu->trang_thai_quy_trinh === PhieuDanhGia::QUY_TRINH_TRA_VE_CHINH_SUA
            && $phieu->han_bo_sung_phieu && now()->gt($phieu->han_bo_sung_phieu)) {
            return back()->withErrors(['msg' => 'Đã quá hạn bổ sung phiếu.']);
        }

        if (! $this->phieuService->coTheNop($phieu)) {
            return back()->withErrors(['msg' => 'Phiếu đã được nộp trước đó.']);
        }

        $phieu->update([
            'trang_thai' => PhieuDanhGia::TRANG_THAI_DA_NOP,
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_CHO_BCS_DUYET,
            'ngay_nop' => now(),
            'ly_do_tra_ve' => null,
            'han_bo_sung_phieu' => null,
        ]);

        LichSuDuyetPhieu::create([
            'phieu_id' => $phieu->id,
            'nguoi_duyet_id' => Auth::id(),
            'cap_duyet' => 'Sinh viên nộp',
            'hanh_dong' => 'Nộp',
            'ghi_chu' => $phieu->ghi_chu_sv,
        ]);

        ThongBao::create([
            'tieu_de' => 'Sinh vien da nop phieu ren luyen',
            'noi_dung' => "{$sinhVien->ho_ten} da nop phieu danh gia dot {$dot->ten_dot}.",
            'loai' => 'Đợt đánh giá',
            'dot_id' => $dot->id,
            'phieu_id' => $phieu->id,
            'muc_do' => 'Quan trong',
            'doi_tuong_nhan' => 'Role',
            'role_nhan' => 'CV',
            'gui_boi' => Auth::id(),
            'ngay_gui' => now(),
            'tu_dong' => true,
        ]);

        return back()->with('success', 'Đã nộp phiếu đánh giá rèn luyện thành công!');
    }

    // ──────────────────────────────────────────────────────────
    // MINH CHỨNG
    // ──────────────────────────────────────────────────────────

    public function uploadMinhChung(Request $request)
    {
        $sinhVien = SinhVien::where('user_id', Auth::id())->firstOrFail();
        $dot = $this->phieuService->getDotDangMo();
        abort_if(! $dot, 422, 'Không có đợt đánh giá đang mở.');

        $phieu = PhieuDanhGia::where('dot_id', $dot->id)->where('sv_id', $sinhVien->id)->firstOrFail();

        $request->validate([
            'tc_id' => 'required|exists:tieu_chi,id',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'mo_ta' => 'nullable|string|max:500',
        ]);

        $file = $request->file('file');
        $path = $file->store('minh_chung', 'public');
        $url = Storage::url($path);

        MinhChung::create([
            'phieu_id' => $phieu->id,
            'tc_id' => $request->tc_id,
            'ten_file' => basename($path),
            'ten_goc' => $file->getClientOriginalName(),
            'duong_dan' => $url,
            'url_xem_truoc' => $url,
            'loai_file' => $file->getMimeType(),
            'mime_type' => $file->getMimeType(),
            'kich_thuoc' => $file->getSize(),
            'mo_ta' => $request->mo_ta,
            'trang_thai' => 'Chờ duyệt',
            'trang_thai_xu_ly' => 'Chờ duyệt',
            'uploaded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Đã tải lên minh chứng. Đang chờ duyệt.');
    }

    // ──────────────────────────────────────────────────────────
    // KHIẾU NẠI
    // ──────────────────────────────────────────────────────────

    public function nopLaiMinhChung(Request $request, int $id)
    {
        $sinhVien = SinhVien::where('user_id', Auth::id())->firstOrFail();
        $minhChung = MinhChung::whereHas('phieu', fn ($query) => $query->where('sv_id', $sinhVien->id))
            ->findOrFail($id);

        if ($minhChung->trang_thai_xu_ly !== 'Cần bổ sung') {
            return back()->withErrors(['msg' => 'Minh chứng này không ở trạng thái cần bổ sung.']);
        }

        if ($minhChung->han_bo_sung && now()->gt($minhChung->han_bo_sung)) {
            return back()->withErrors(['msg' => 'Đã quá hạn bổ sung minh chứng.']);
        }

        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'mo_ta' => 'required|string|max:1000',
        ]);

        $file = $request->file('file');
        $path = $file->store('minh_chung', 'public');
        $url = Storage::url($path);

        $minhChung->update([
            'ten_file' => basename($path),
            'ten_goc' => $file->getClientOriginalName(),
            'duong_dan' => $url,
            'url_xem_truoc' => $url,
            'loai_file' => $file->getMimeType(),
            'mime_type' => $file->getMimeType(),
            'kich_thuoc' => $file->getSize(),
            'mo_ta' => $request->mo_ta,
            'trang_thai' => 'Chờ duyệt',
            'trang_thai_xu_ly' => 'Chờ duyệt',
            'so_lan_bo_sung' => $minhChung->so_lan_bo_sung + 1,
            'ngay_nop_lai' => now(),
            'duyet_boi' => null,
            'ngay_duyet' => null,
        ]);

        return back()->with('success', 'Đã nộp lại minh chứng để CTSV xem xét.');
    }

    public function guiKhieuNai(Request $request)
    {
        $sinhVien = SinhVien::where('user_id', Auth::id())->firstOrFail();
        $dot = $this->phieuService->getDotDangMo();
        abort_if(! $dot, 422, 'Không có đợt đánh giá đang mở.');

        $phieu = PhieuDanhGia::where('dot_id', $dot->id)->where('sv_id', $sinhVien->id)->firstOrFail();
        $thoiGianKhieuNai = ThoiGianKhieuNai::where('dot_id', $dot->id)
            ->where('ngay_bat_dau', '<=', now())
            ->where('ngay_ket_thuc', '>=', now())
            ->latest()
            ->first();

        if (! $thoiGianKhieuNai) {
            return back()->withErrors(['msg' => 'Hiện không trong thời gian khiếu nại của đợt này.']);
        }

        $request->validate([
            'noi_dung' => 'required|string|max:3000',
            'tc_id' => 'nullable|exists:tieu_chi,id',
            'diem_de_nghi' => 'nullable|numeric|min:0|max:100',
            'loai_khieu_nai' => 'nullable|in:Theo tiêu chí,Tổng điểm',
        ]);

        KhieuNai::create([
            'phieu_id' => $phieu->id,
            'loai_khieu_nai' => $request->loai_khieu_nai ?? ($request->tc_id ? 'Theo tiêu chí' : 'Tổng điểm'),
            'thoi_gian_khieu_nai_id' => $thoiGianKhieuNai->id,
            'sv_id' => $sinhVien->id,
            'tc_id' => $request->tc_id,
            'noi_dung' => $request->noi_dung,
            'diem_de_nghi' => $request->diem_de_nghi,
            'trang_thai' => 'Chờ xử lý',
        ]);

        return back()->with('success', 'Đã gửi khiếu nại. Vui lòng chờ phản hồi.');
    }
}
