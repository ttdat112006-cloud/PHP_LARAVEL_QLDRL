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
use Illuminate\Support\Facades\Schema;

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

        $sheets->getCollection()->each(function (PhieuDanhGia $phieu) {
            $phieu->setAttribute('can_advisor_approve', $this->canApprove($phieu));
        });

        $stats = [
            'cho_duyet' => $sheets->total(),
            'da_nop' => PhieuDanhGia::whereHas('sinhVien', fn ($q) => $q->whereIn('lop_id', $lopIds))
                ->where('trang_thai', PhieuDanhGia::TRANG_THAI_DA_NOP)->count(),
            'da_duyet' => PhieuDanhGia::whereHas('sinhVien', fn ($q) => $q->whereIn('lop_id', $lopIds))
                ->where('trang_thai', PhieuDanhGia::TRANG_THAI_CV_DUYET)->count(),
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

        $canApprove = $this->canApprove($phieu);
        $canBcsConfirm = $phieu->choBanCanSuDuyet() && ! $phieu->isLocked();

        return view('advisor.phieu.show', compact('phieu', 'canApprove', 'canBcsConfirm'));
    }

    public function duyet(Request $request, int $id)
    {
        $phieu = PhieuDanhGia::with('chiTiets', 'dot.quyTac')->findOrFail($id);

        $this->assertCanAccess($phieu);

        if (! $this->canApprove($phieu)) {
            return back()->withErrors(['msg' => 'Phiếu chưa sẵn sàng để cố vấn duyệt hoặc đã bị khóa.']);
        }

        if ($phieu->minhChungs()->whereIn('trang_thai_xu_ly', ['Chờ duyệt', 'Cần bổ sung'])->exists()) {
            return back()->withErrors(['msg' => 'Phiếu còn minh chứng chưa xử lý xong.']);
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
                if (Schema::hasTable('lich_su_thay_doi_diem')) {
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
                }
                $total += $score;
            }

            $updateData = [
                'tong_diem_cv' => min(100, $total),
                'trang_thai' => PhieuDanhGia::TRANG_THAI_CV_DUYET,
                'ngay_cv_duyet' => now(),
                'cv_duyet_boi' => Auth::id(),
                'ghi_chu_cv' => $request->ghi_chu_cv,
            ];

            foreach ([
                'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_CHO_CTSV_DUYET,
                'ngay_co_van_duyet' => now(),
                'co_van_duyet_id' => Auth::id(),
            ] as $column => $value) {
                if (Schema::hasColumn('phieu_danh_gia', $column)) {
                    $updateData[$column] = $value;
                }
            }

            $phieu->update($updateData);

            if (Schema::hasTable('lich_su_duyet_phieu')) {
                LichSuDuyetPhieu::create([
                    'phieu_id' => $phieu->id,
                    'nguoi_duyet_id' => Auth::id(),
                    'cap_duyet' => 'Cố vấn duyệt',
                    'hanh_dong' => 'Duyệt',
                    'ghi_chu' => $request->ghi_chu_cv,
                ]);
            }
        });

        return back()->with('success', 'Đã duyệt phiếu cấp Cố vấn học tập.');
    }

    public function traVe(Request $request, int $id)
    {
        $phieu = PhieuDanhGia::findOrFail($id);
        $this->assertCanAccess($phieu);

        if ($phieu->isLocked() || ! in_array($phieu->trang_thai_quy_trinh, [
            PhieuDanhGia::QUY_TRINH_CHO_CV_DUYET,
            PhieuDanhGia::QUY_TRINH_CHO_CTSV_DUYET,
        ], true)) {
            return back()->withErrors(['msg' => 'Phiếu không ở trạng thái có thể trả về.']);
        }

        $data = $request->validate([
            'ly_do_tra_ve' => 'required|string|max:2000',
            'han_bo_sung_phieu' => 'required|date|after:now',
        ]);

        $phieu->update([
            'trang_thai' => PhieuDanhGia::TRANG_THAI_CHUA_NOP,
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_TRA_VE_CHINH_SUA,
            'ly_do_tra_ve' => $data['ly_do_tra_ve'],
            'han_bo_sung_phieu' => $data['han_bo_sung_phieu'],
            'tra_ve_boi' => Auth::id(),
            'tra_ve_luc' => now(),
        ]);

        LichSuDuyetPhieu::create([
            'phieu_id' => $phieu->id,
            'nguoi_duyet_id' => Auth::id(),
            'cap_duyet' => 'Cố vấn',
            'hanh_dong' => 'Trả về bổ sung',
            'ghi_chu' => $data['ly_do_tra_ve'],
        ]);

        return back()->with('success', 'Đã trả phiếu cho sinh viên bổ sung.');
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

    private function canApprove(PhieuDanhGia $phieu): bool
    {
        if ($phieu->isLocked()) {
            return false;
        }

        return $phieu->choCoVanDuyet();
    }
}
