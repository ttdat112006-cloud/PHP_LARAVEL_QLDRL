<?php

namespace App\Http\Controllers;

use App\Models\CoVanHocTap;
use App\Models\KhieuNai;
use App\Models\LichSuDuyetPhieu;
use App\Models\LichSuThayDoiDiem;
use App\Models\PhanCongCoVan;
use App\Models\PhieuDanhGia;
use App\Services\PhieuDanhGiaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdvisorController extends Controller
{
    public function __construct(private PhieuDanhGiaService $phieuService) {}

    public function dashboard()
    {
        $coVan = CoVanHocTap::where('user_id', Auth::id())->first();
        abort_if(! $coVan, 403, 'Bạn không có hồ sơ cố vấn học tập.');

        // Lấy danh sách lớp được phân công
        $lopIds = PhanCongCoVan::where('co_van_id', $coVan->id)
            ->where('trang_thai', true)
            ->pluck('lop_id');

        $sheets = PhieuDanhGia::with('sinhVien.lop', 'dot')
            ->whereHas('sinhVien', fn ($q) => $q->whereIn('lop_id', $lopIds))
            ->latest()
            ->paginate(20);

        $stats = [
            'cho_duyet' => $sheets->total(),
            'da_nop' => PhieuDanhGia::whereHas('sinhVien', fn ($q) => $q->whereIn('lop_id', $lopIds))
                ->where('trang_thai', 'Đã nộp')->count(),
            'da_duyet' => PhieuDanhGia::whereHas('sinhVien', fn ($q) => $q->whereIn('lop_id', $lopIds))
                ->where('trang_thai', 'CV đã duyệt')->count(),
        ];

        return view('advisor.dashboard', compact('coVan', 'sheets', 'stats', 'lopIds'));
    }

    public function phieuShow(int $id)
    {
        $phieu = PhieuDanhGia::with([
            'sinhVien.lop',
            'dot.quyTac',
            'chiTiets.tieuChi.boTieuChi',
            'minhChungs.tieuChi',
            'khieuNais',
        ])->findOrFail($id);

        // Kiểm tra cố vấn có quyền xem phiếu này không
        $this->assertCanAccess($phieu);

        return view('advisor.phieu.show', compact('phieu'));
    }

    public function duyet(Request $request, int $id)
    {
        $phieu = PhieuDanhGia::with('chiTiets', 'dot.quyTac')->findOrFail($id);

        $this->assertCanAccess($phieu);

        if ($phieu->trang_thai !== 'Đã nộp') {
            return back()->withErrors(['msg' => 'Phiếu chưa được sinh viên nộp.']);
        }

        $request->validate([
            'scores' => 'nullable|array',
            'scores.*' => 'nullable|numeric|min:0|max:100',
            'ghi_chu_cv' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($request, $phieu) {
            $total = 0;

            foreach ($phieu->chiTiets as $ct) {
                $score = (float) ($request->input("scores.{$ct->tc_id}") ?? $ct->diem_sv ?? 0);
                $oldScore = $ct->diem_cv;
                $ct->update(['diem_cv' => $score]);
                LichSuThayDoiDiem::create([
                    'phieu_id' => $phieu->id,
                    'chi_tiet_id' => $ct->id,
                    'tieu_chi_id' => $ct->tc_id,
                    'nguoi_sua_id' => Auth::id(),
                    'vai_tro_sua' => 'Cố vấn',
                    'diem_truoc' => $oldScore,
                    'diem_sau' => $score,
                    'ly_do' => $request->ghi_chu_cv,
                ]);
                $total += $score;
            }

            $phieu->update([
                'tong_diem_cv' => min(100, $total),
                'trang_thai' => 'CV đã duyệt',
                'trang_thai_quy_trinh' => 'Cố vấn đã duyệt',
                'ngay_cv_duyet' => now(),
                'ngay_co_van_duyet' => now(),
                'cv_duyet_boi' => Auth::id(),
                'co_van_duyet_id' => Auth::id(),
                'ghi_chu_cv' => $request->ghi_chu_cv,
            ]);

            LichSuDuyetPhieu::create([
                'phieu_id' => $phieu->id,
                'nguoi_duyet_id' => Auth::id(),
                'cap_duyet' => 'Cố vấn duyệt',
                'hanh_dong' => 'Duyệt',
                'ghi_chu' => $request->ghi_chu_cv,
            ]);
        });

        return back()->with('success', 'Đã duyệt phiếu cấp Cố vấn học tập.');
    }

    public function khieuNaiIndex()
    {
        $coVan = CoVanHocTap::where('user_id', Auth::id())->firstOrFail();
        $lopIds = PhanCongCoVan::where('co_van_id', $coVan->id)->pluck('lop_id');

        $kns = KhieuNai::with('sinhVien', 'phieu', 'tieuChi')
            ->whereHas('sinhVien', fn ($q) => $q->whereIn('lop_id', $lopIds))
            ->latest()
            ->paginate(20);

        return view('advisor.khieu_nai.index', compact('kns'));
    }

    private function assertCanAccess(PhieuDanhGia $phieu): void
    {
        $coVan = CoVanHocTap::where('user_id', Auth::id())->first();
        abort_if(! $coVan, 403);

        $lopId = $phieu->sinhVien?->lop_id;

        $allowed = PhanCongCoVan::where('co_van_id', $coVan->id)
            ->where('lop_id', $lopId)
            ->where('trang_thai', true)
            ->exists();

        abort_if(! $allowed, 403, 'Bạn không phụ trách lớp này.');
    }
}
