<?php

namespace App\Http\Controllers;

use App\Models\PhieuDanhGia;
use App\Models\ChiTietDiemRenLuyen;
use App\Models\LichSuDuyet;
use App\Models\SinhVien;
use App\Models\KyDanhGia;
use App\Services\ScoreIntegrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentScoreController extends Controller
{
    protected $scoreService;

    public function __construct(ScoreIntegrationService $scoreService)
    {
        $this->scoreService = $scoreService;
    }

    public function syncScores($sinhVienId, $kyDanhGiaId)
    {
        $phieu = $this->scoreService->calculateSystemScores($sinhVienId, $kyDanhGiaId);
        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Đồng bộ điểm học tập và hệ thống tự động thành công!',
                'phieu' => $phieu->load('chiTiets.tieuChi')
            ]);
        }
        return back()->with('success', 'Đồng bộ điểm học tập thành công!');
    }

    /**
     * Step 1: Student self-evaluates (Sinh viên tự đánh giá).
     */
    public function selfEvaluate(Request $request, $sheetId)
    {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;

        $phieu = PhieuDanhGia::findOrFail($sheetId);

        if (!$sinhVien || $phieu->sinh_vien_id !== $sinhVien->id) {
            return response()->json(['message' => 'Bạn không được phép chỉnh sửa phiếu đánh giá này.'], 403);
        }

        if ($phieu->trang_thai !== 'chua_lam' && $phieu->trang_thai !== 'dang_lam') {
            return response()->json(['message' => 'Phiếu đánh giá đã được nộp hoặc đang trong quá trình duyệt.'], 400);
        }

        $request->validate([
            'diem_tu_khai' => 'required|array',
            'diem_tu_khai.*.tieu_chi_id' => 'required|exists:tieu_chi,id',
            'diem_tu_khai.*.score' => 'required|numeric|min:0',
            'diem_tu_khai.*.note' => 'nullable|string',
            'nop_phieu' => 'required|boolean',
        ]);

        DB::transaction(function () use ($request, $phieu) {
            foreach ($request->diem_tu_khai as $item) {
                $tieuChiMax = DB::table('tieu_chi')->where('id', $item['tieu_chi_id'])->value('diem_toi_da');
                $score = min($tieuChiMax, $item['score']);

                ChiTietDiemRenLuyen::updateOrInsert(
                    [
                        'phieu_danh_gia_id' => $phieu->id,
                        'tieu_chi_id' => $item['tieu_chi_id'],
                    ],
                    [
                        'diem_sinh_vien_nhap' => $score,
                        'diem_chinh_thuc' => $score, // Default official score to student self-eval
                        'ghi_chu_sinh_vien' => $item['note'] ?? null,
                        'trang_thai' => 'dang_lam',
                    ]
                );
            }

            // Recalculate student sum
            $totalStudentScore = DB::table('chi_tiet_diem_ren_luyen')
                ->where('phieu_danh_gia_id', $phieu->id)
                ->sum('diem_sinh_vien_nhap');

            $phieu->update([
                'tong_diem_sinh_vien' => min(100.00, $totalStudentScore),
                'tong_diem_chinh_thuc' => min(100.00, $totalStudentScore),
                'trang_thai' => $request->nop_phieu ? 'cho_lop_duyet' : 'dang_lam',
                'ngay_nop' => $request->nop_phieu ? Carbon::now() : null,
                'ngay_bat_dau_lam' => $phieu->ngay_bat_dau_lam ?: Carbon::now(),
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $request->nop_phieu ? 'Đã nộp phiếu điểm rèn luyện lên cấp Lớp!' : 'Đã lưu bản nháp tự đánh giá.',
                'phieu' => $phieu->fresh('chiTiets')
            ]);
        }

        $msg = $request->nop_phieu ? 'Đã nộp phiếu điểm rèn luyện lên cấp Lớp!' : 'Đã lưu bản nháp tự đánh giá.';
        return redirect('/student')->with('success', $msg);
    }

    /**
     * Step 2: Class Monitor reviews and approves (Ban cán sự lớp duyệt).
     */
    public function classApprove(Request $request, $sheetId)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        if (!in_array('ban_can_su_lop', $roleCodes) && !in_array('co_van_hoc_tap', $roleCodes) && !in_array('phong_ctsv', $roleCodes)) {
            return response()->json(['message' => 'Bạn không có quyền duyệt cấp này.'], 403);
        }

        $phieu = PhieuDanhGia::findOrFail($sheetId);
        $sinhVien = SinhVien::findOrFail($phieu->sinh_vien_id);

        // Check if class monitor belongs to same class
        if (in_array('ban_can_su_lop', $roleCodes) && (!in_array('co_van_hoc_tap', $roleCodes) && !in_array('phong_ctsv', $roleCodes))) {
            $bcsStudent = $user->sinhVien;
            if ($bcsStudent->lop_id !== $sinhVien->lop_id) {
                return response()->json(['message' => 'Bạn chỉ được duyệt sinh viên cùng lớp.'], 403);
            }
        }

        if ($phieu->trang_thai !== 'cho_lop_duyet') {
            return response()->json(['message' => 'Phiếu đánh giá không ở trạng thái chờ lớp duyệt.'], 400);
        }

        $request->validate([
            'diem_lop' => 'nullable|array',
            'diem_lop.*.tieu_chi_id' => 'required_with:diem_lop|exists:tieu_chi,id',
            'diem_lop.*.score' => 'required_with:diem_lop|numeric|min:0',
            'diem_lop.*.note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $phieu, $user) {
            if ($request->has('diem_lop')) {
                foreach ($request->diem_lop as $item) {
                    $tieuChiMax = DB::table('tieu_chi')->where('id', $item['tieu_chi_id'])->value('diem_toi_da');
                    $score = min($tieuChiMax, $item['score']);

                    ChiTietDiemRenLuyen::updateOrInsert(
                        [
                            'phieu_danh_gia_id' => $phieu->id,
                            'tieu_chi_id' => $item['tieu_chi_id'],
                        ],
                        [
                            'diem_lop_duyet' => $score,
                            'diem_chinh_thuc' => $score,
                            'ghi_chu_lop' => $item['note'] ?? null,
                        ]
                    );
                }
            } else {
                // Fallback: Copy from student self-evaluation or system score
                $details = ChiTietDiemRenLuyen::where('phieu_danh_gia_id', $phieu->id)->get();
                foreach ($details as $detail) {
                    $score = $detail->diem_sinh_vien_nhap ?? $detail->diem_he_thong_goi_y ?? 0.00;
                    $detail->update([
                        'diem_lop_duyet' => $score,
                        'diem_chinh_thuc' => $score,
                    ]);
                }
            }

            // Recalculate class sum
            $totalClassScore = DB::table('chi_tiet_diem_ren_luyen')
                ->where('phieu_danh_gia_id', $phieu->id)
                ->sum('diem_lop_duyet');

            $phieu->update([
                'tong_diem_lop' => min(100.00, $totalClassScore),
                'tong_diem_chinh_thuc' => min(100.00, $totalClassScore),
                'trang_thai' => 'cho_covan_duyet',
            ]);

            LichSuDuyet::create([
                'loai_doi_tuong' => 'phieu_danh_gia',
                'doi_tuong_id' => $phieu->id,
                'cap_duyet' => 'Lớp duyệt',
                'hanh_dong' => 'duyet',
                'diem_truoc' => $phieu->tong_diem_sinh_vien,
                'diem_sau' => $totalClassScore,
                'nguoi_thuc_hien_id' => $user->id,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tập thể lớp đã duyệt phiếu điểm rèn luyện!',
                'phieu' => $phieu->fresh('chiTiets')
            ]);
        }

        return redirect('/monitor')->with('success', 'Đã duyệt phiếu điểm lớp thành công.');
    }

    /**
     * Step 3: Advisor reviews and chốt điểm (Cố vấn học tập duyệt).
     */
    public function advisorApprove(Request $request, $sheetId)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        if (!in_array('co_van_hoc_tap', $roleCodes) && !in_array('phong_ctsv', $roleCodes)) {
            return response()->json(['message' => 'Bạn không có quyền duyệt cấp này.'], 403);
        }

        $phieu = PhieuDanhGia::findOrFail($sheetId);
        $sinhVien = SinhVien::findOrFail($phieu->sinh_vien_id);

        // Verify advisor assignment
        if (in_array('co_van_hoc_tap', $roleCodes) && !in_array('phong_ctsv', $roleCodes)) {
            $isAdvisor = DB::table('phan_cong_co_van')
                ->join('nhan_su', 'phan_cong_co_van.nhan_su_id', '=', 'nhan_su.id')
                ->where('nhan_su.nguoi_dung_id', $user->id)
                ->where('phan_cong_co_van.lop_id', $sinhVien->lop_id)
                ->exists();
            if (!$isAdvisor) {
                return response()->json(['message' => 'Bạn không phải là Cố vấn học tập được phân công của lớp này.'], 403);
            }
        }

        if ($phieu->trang_thai !== 'cho_covan_duyet') {
            return response()->json(['message' => 'Phiếu đánh giá chưa được Lớp duyệt hoặc đã duyệt xong cấp cố vấn.'], 400);
        }

        $request->validate([
            'diem_covan' => 'required|array',
            'diem_covan.*.tieu_chi_id' => 'required|exists:tieu_chi,id',
            'diem_covan.*.score' => 'required|numeric|min:0',
            'diem_covan.*.note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $phieu, $user) {
            foreach ($request->diem_covan as $item) {
                $tieuChiMax = DB::table('tieu_chi')->where('id', $item['tieu_chi_id'])->value('diem_toi_da');
                $score = min($tieuChiMax, $item['score']);

                ChiTietDiemRenLuyen::updateOrInsert(
                    [
                        'phieu_danh_gia_id' => $phieu->id,
                        'tieu_chi_id' => $item['tieu_chi_id'],
                    ],
                    [
                        'diem_co_van_duyet' => $score,
                        'diem_chinh_thuc' => $score, // Default official score to advisor score
                        'ghi_chu_co_van' => $item['note'] ?? null,
                    ]
                );
            }

            $totalAdvisorScore = DB::table('chi_tiet_diem_ren_luyen')
                ->where('phieu_danh_gia_id', $phieu->id)
                ->sum('diem_co_van_duyet');

            $phieu->update([
                'tong_diem_co_van' => min(100.00, $totalAdvisorScore),
                'tong_diem_chinh_thuc' => min(100.00, $totalAdvisorScore),
                'trang_thai' => 'cho_pctsv_duyet',
            ]);

            LichSuDuyet::create([
                'loai_doi_tuong' => 'phieu_danh_gia',
                'doi_tuong_id' => $phieu->id,
                'cap_duyet' => 'Cố vấn duyệt',
                'hanh_dong' => 'duyet',
                'diem_truoc' => $phieu->tong_diem_lop,
                'diem_sau' => $totalAdvisorScore,
                'nguoi_thuc_hien_id' => $user->id,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cố vấn học tập đã duyệt và chốt điểm rèn luyện cấp lớp!',
                'phieu' => $phieu->fresh('chiTiets')
            ]);
        }
        return redirect('/advisor')->with('success', 'Cố vấn học tập đã duyệt và chốt điểm rèn luyện cấp lớp!');
    }

    /**
     * Step 4: PCTSV final review & lock (Phòng CTSV chốt và khóa điểm).
     */
    public function pctsvApprove(Request $request, $sheetId)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        if (!in_array('phong_ctsv', $roleCodes) && !in_array('admin_he_thong', $roleCodes)) {
            return response()->json(['message' => 'Chỉ nhân sự Phòng CTSV mới được khóa điểm.'], 403);
        }

        $phieu = PhieuDanhGia::findOrFail($sheetId);

        if ($phieu->trang_thai !== 'cho_pctsv_duyet') {
            return response()->json(['message' => 'Phiếu đánh giá chưa ở trạng thái chờ duyệt cấp Trường.'], 400);
        }

        $request->validate([
            'diem_pctsv' => 'required|array',
            'diem_pctsv.*.tieu_chi_id' => 'required|exists:tieu_chi,id',
            'diem_pctsv.*.score' => 'required|numeric|min:0',
            'diem_pctsv.*.note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $phieu, $user) {
            foreach ($request->diem_pctsv as $item) {
                $tieuChiMax = DB::table('tieu_chi')->where('id', $item['tieu_chi_id'])->value('diem_toi_da');
                $score = min($tieuChiMax, $item['score']);

                ChiTietDiemRenLuyen::updateOrInsert(
                    [
                        'phieu_danh_gia_id' => $phieu->id,
                        'tieu_chi_id' => $item['tieu_chi_id'],
                    ],
                    [
                        'diem_pctsv_duyet' => $score,
                        'diem_chinh_thuc' => $score,
                        'ghi_chu_pctsv' => $item['note'] ?? null,
                    ]
                );
            }

            $totalPctsvScore = DB::table('chi_tiet_diem_ren_luyen')
                ->where('phieu_danh_gia_id', $phieu->id)
                ->sum('diem_chinh_thuc');

            // Grade Classification based on total score
            $rank = 'Yeu';
            if ($totalPctsvScore >= 90) {
                $rank = 'Xuat sac';
            } elseif ($totalPctsvScore >= 80) {
                $rank = 'Tot';
            } elseif ($totalPctsvScore >= 65) {
                $rank = 'Kha';
            } elseif ($totalPctsvScore >= 50) {
                $rank = 'Trung binh';
            }

            $phieu->update([
                'tong_diem_pctsv' => min(100.00, $totalPctsvScore),
                'tong_diem_chinh_thuc' => min(100.00, $totalPctsvScore),
                'xep_loai' => $rank,
                'trang_thai' => 'da_khoa', // Lock state
                'ngay_khoa' => Carbon::now(),
            ]);

            LichSuDuyet::create([
                'loai_doi_tuong' => 'phieu_danh_gia',
                'doi_tuong_id' => $phieu->id,
                'cap_duyet' => 'Phòng CTSV duyệt',
                'hanh_dong' => 'chot_khoa',
                'diem_truoc' => $phieu->tong_diem_co_van,
                'diem_sau' => $totalPctsvScore,
                'nguoi_thuc_hien_id' => $user->id,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Phòng CTSV đã chốt điểm rèn luyện chính thức và khóa phiếu thành công!',
                'phieu' => $phieu->fresh('chiTiets')
            ]);
        }
        return redirect('/pctsv')->with('success', 'Phòng CTSV đã chốt điểm rèn luyện chính thức và khóa phiếu thành công!');
    }
}
