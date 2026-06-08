<?php

namespace App\Http\Controllers;

use App\Models\YeuCauCongDiem;
use App\Models\SinhVien;
use App\Models\KyDanhGia;
use App\Models\TieuChi;
use App\Models\PhieuDanhGia;
use App\Models\ChiTietDiemRenLuyen;
use App\Models\LichSuDuyet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MinhChungController extends Controller
{
    /**
     * Student submits a new point claim with uploaded evidence files.
     */
    public function submitClaim(Request $request)
    {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;

        if (!$sinhVien) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Chỉ tài khoản sinh viên mới được gửi yêu cầu cộng điểm.'], 403);
            }
            return back()->withErrors(['message' => 'Chỉ tài khoản sinh viên mới được gửi yêu cầu cộng điểm.']);
        }

        $request->validate([
            'ky_danh_gia_id' => 'required|exists:ky_danh_gia,id',
            'tieu_chi_id' => 'required|exists:tieu_chi,id',
            'diem_de_nghi' => 'required|numeric|min:0.1',
            'noi_dung_giai_trinh' => 'required|string',
            'minh_chung_files' => 'required|array|min:1',
            'minh_chung_files.*' => 'required|file|mimes:jpeg,png,pdf,docx,doc|max:5120', // Max 5MB per file
        ]);

        $tieuChi = TieuChi::findOrFail($request->tieu_chi_id);

        if (!$tieuChi->cho_phep_sinh_vien_tu_khai) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tiêu chí này không cho phép sinh viên tự khai.'], 400);
            }
            return back()->withErrors(['tieu_chi_id' => 'Tiêu chí này không cho phép sinh viên tự khai.'])->withInput();
        }

        if ($request->diem_de_nghi > $tieuChi->diem_toi_da) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Điểm đề nghị vượt quá điểm tối đa của tiêu chí (' . $tieuChi->diem_toi_da . 'đ).'], 400);
            }
            return back()->withErrors(['diem_de_nghi' => 'Điểm đề nghị vượt quá điểm tối đa của tiêu chí (' . $tieuChi->diem_toi_da . 'đ).'])->withInput();
        }

        // Create the claim request
        $claim = YeuCauCongDiem::create([
            'sinh_vien_id' => $sinhVien->id,
            'ky_danh_gia_id' => $request->ky_danh_gia_id,
            'tieu_chi_id' => $request->tieu_chi_id,
            'diem_de_nghi' => $request->diem_de_nghi,
            'noi_dung_giai_trinh' => $request->noi_dung_giai_trinh,
            'trang_thai' => 'cho_lop_duyet', // Starts at class level review
            'ngay_gui' => Carbon::now(),
        ]);

        // Upload and save evidence files
        if ($request->hasFile('minh_chung_files')) {
            foreach ($request->file('minh_chung_files') as $file) {
                $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                
                // Fetch file details before moving the temporary file
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getClientMimeType();
                $size = $file->getSize();
                
                $file->move(public_path('uploads/minh_chung'), $fileName);
                $fileUrl = asset('uploads/minh_chung/' . $fileName);
                
                DB::table('minh_chung_yeu_cau')->insert([
                    'yeu_cau_cong_diem_id' => $claim->id,
                    'ten_tep' => $originalName,
                    'duong_dan_tep' => $fileUrl,
                    'loai_tep' => $mimeType,
                    'kich_thuoc' => $size,
                    'ngay_tai_len' => Carbon::now(),
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Gửi yêu cầu cộng điểm thành công! Đang chờ Ban cán sự lớp duyệt.',
                'claim' => $claim
            ], 201);
        }

        return redirect('/student')->with('success', 'Gửi yêu cầu cộng điểm thành công! Đang chờ Ban cán sự lớp duyệt.');
    }

    /**
     * Approve point claims at different levels (Ban cán sự, Cố vấn, or PCTSV).
     */
    public function approveClaim(Request $request, $claimId)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        $claim = YeuCauCongDiem::findOrFail($claimId);

        $request->validate([
            'hanh_dong' => 'required|in:duyet,tu_choi',
            'ghi_chu' => 'nullable|string',
        ]);

        // 1. Rejection logic (any level can reject and end the flow)
        if ($request->hanh_dong === 'tu_choi') {
            $claim->update([
                'trang_thai' => 'da_tu_choi',
                'nguoi_duyet_hien_tai_id' => $user->id,
            ]);
            
            LichSuDuyet::create([
                'loai_doi_tuong' => 'yeu_cau_cong_diem',
                'doi_tuong_id' => $claim->id,
                'cap_duyet' => $claim->trang_thai,
                'hanh_dong' => 'tu_choi',
                'diem_truoc' => $claim->diem_de_nghi,
                'diem_sau' => 0,
                'nguoi_thuc_hien_id' => $user->id,
                'ghi_chu' => $request->ghi_chu,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Yêu cầu cộng điểm đã bị từ chối phê duyệt.']);
            }
            return back()->with('success', 'Yêu cầu cộng điểm đã bị từ chối phê duyệt.');
        }

        // 2. Approval level check & progression
        $sinhVien = SinhVien::findOrFail($claim->sinh_vien_id);
        $nextStatus = '';
        $diemTruoc = $claim->diem_de_nghi;

        if ($claim->trang_thai === 'cho_lop_duyet') {
            // Must be class monitor in same class
            if (!in_array('ban_can_su_lop', $roleCodes) && !in_array('giang_vien', $roleCodes) && !in_array('phong_ctsv', $roleCodes)) {
                return response()->json(['message' => 'Bạn không phải là Ban cán sự lớp để duyệt cấp này.'], 403);
            }
            
            // Check if BCS belongs to the same class as student
            $bcsStudent = $user->sinhVien;
            if (in_array('ban_can_su_lop', $roleCodes) && $bcsStudent && $bcsStudent->lop_id !== $sinhVien->lop_id) {
                return response()->json(['message' => 'Bạn chỉ được duyệt sinh viên lớp của mình.'], 403);
            }

            $nextStatus = 'cho_covan_duyet';
            $capDuyet = 'Lớp trưởng duyệt';

        } elseif ($claim->trang_thai === 'cho_covan_duyet') {
            // Must be class Advisor (Cố vấn)
            if (!in_array('giang_vien', $roleCodes) && !in_array('phong_ctsv', $roleCodes)) {
                return response()->json(['message' => 'Bạn không phải là Cố vấn học tập của lớp.'], 403);
            }

            // Verify if this advisor is assigned to student's class
            if (in_array('giang_vien', $roleCodes)) {
                $isAdvisor = DB::table('phan_cong_co_van')
                    ->join('nhan_su', 'phan_cong_co_van.nhan_su_id', '=', 'nhan_su.id')
                    ->where('nhan_su.nguoi_dung_id', $user->id)
                    ->where('phan_cong_co_van.lop_id', $sinhVien->lop_id)
                    ->exists();
                
                if (!$isAdvisor) {
                    return response()->json(['message' => 'Bạn không phải là Cố vấn học tập được phân công của lớp này.'], 403);
                }
            }

            $nextStatus = 'cho_pctsv_duyet';
            $capDuyet = 'Cố vấn duyệt';

        } elseif ($claim->trang_thai === 'cho_pctsv_duyet') {
            // Must be PCTSV
            if (!in_array('phong_ctsv', $roleCodes) && !in_array('admin_he_thong', $roleCodes)) {
                return response()->json(['message' => 'Chỉ cán bộ phòng CTSV mới được duyệt cấp cuối cùng này.'], 403);
            }

            $nextStatus = 'da_duyet'; // Final approval status
            $capDuyet = 'Phòng CTSV duyệt';

        } else {
            return response()->json(['message' => 'Yêu cầu này đã được duyệt xong hoặc không ở trạng thái hợp lệ.'], 400);
        }

        // Save status update
        $claim->update([
            'trang_thai' => $nextStatus,
            'nguoi_duyet_hien_tai_id' => $user->id,
        ]);

        // Audit Trail Log
        LichSuDuyet::create([
            'loai_doi_tuong' => 'yeu_cau_cong_diem',
            'doi_tuong_id' => $claim->id,
            'cap_duyet' => $capDuyet,
            'hanh_dong' => 'duyet',
            'diem_truoc' => $diemTruoc,
            'diem_sau' => $claim->diem_de_nghi,
            'nguoi_thuc_hien_id' => $user->id,
            'ghi_chu' => $request->ghi_chu,
        ]);

        // If it is final approval, apply the score to student sheet!
        if ($nextStatus === 'da_duyet') {
            $phieu = PhieuDanhGia::firstOrCreate(
                ['sinh_vien_id' => $sinhVien->id, 'ky_danh_gia_id' => $claim->ky_danh_gia_id],
                ['trang_thai' => 'chua_lam']
            );

            $detail = ChiTietDiemRenLuyen::firstOrCreate(
                ['phieu_danh_gia_id' => $phieu->id, 'tieu_chi_id' => $claim->tieu_chi_id]
            );

            // Fetch current student score for this criteria and add the approved claim score, capped at criteria max
            $currentScore = $detail->diem_sinh_vien_nhap ?: 0.00;
            $tieuChiMax = DB::table('tieu_chi')->where('id', $claim->tieu_chi_id)->value('diem_toi_da');

            $newScore = min($tieuChiMax, $currentScore + $claim->diem_de_nghi);

            $detail->update([
                'diem_sinh_vien_nhap' => $newScore,
                'diem_chinh_thuc' => $newScore, // Sync to official score initially
                'nguon_diem' => 'tu_khai',
            ]);

            // Save the uploaded files to the sheet details evidence table (minh_chung_diem)
            $claimFiles = DB::table('minh_chung_yeu_cau')
                ->where('yeu_cau_cong_diem_id', $claim->id)
                ->get();

            foreach ($claimFiles as $file) {
                DB::table('minh_chung_diem')->insert([
                    'chi_tiet_diem_id' => $detail->id,
                    'ten_tep' => $file->ten_tep,
                    'duong_dan_tep' => $file->duong_dan_tep,
                    'loai_tep' => $file->loai_tep,
                    'kich_thuoc' => $file->kich_thuoc,
                    'mo_ta' => 'Được đồng bộ từ Yêu cầu cộng điểm #' . $claim->id,
                    'nguoi_tai_len_id' => $sinhVien->nguoi_dung_id,
                    'ngay_tai_len' => $file->ngay_tai_len,
                ]);
            }

            // Update sheet total scores
            $totalStudentScore = DB::table('chi_tiet_diem_ren_luyen')
                ->where('phieu_danh_gia_id', $phieu->id)
                ->sum('diem_sinh_vien_nhap');

            $phieu->update([
                'tong_diem_sinh_vien' => min(100.00, $totalStudentScore),
                'tong_diem_chinh_thuc' => min(100.00, $totalStudentScore),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Phê duyệt thành công ở cấp: ' . $capDuyet,
                'claim' => $claim
            ]);
        }
        return back()->with('success', 'Phê duyệt thành công ở cấp: ' . $capDuyet);
    }
}
