<?php

namespace App\Http\Controllers;

use App\Models\SuKien;
use App\Models\MaQrSuKien;
use App\Models\DiemDanhSuKien;
use App\Models\SinhVien;
use App\Models\PhieuDanhGia;
use App\Models\ChiTietDiemRenLuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QrCheckinController extends Controller
{
    /**
     * Generate a new dynamic QR token (called by BTC every 10 seconds).
     */
    public function generateQr($eventId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $event = SuKien::findOrFail($eventId);

        // Check if user is organizer of the event
        if ($event->nguoi_tao_id !== $user->id && !$user->vaiTros->contains('ma_vai_tro', 'admin_he_thong')) {
            return response()->json(['message' => 'Bạn không phải là ban tổ chức sự kiện này.'], 403);
        }

        // Deactivate older QR codes for this event
        MaQrSuKien::where('su_kien_id', $event->id)
            ->where('trang_thai', 'hoat_dong')
            ->update(['trang_thai' => 'het_han']);

        $token = Str::random(40);
        $now = Carbon::now();
        $expiredAt = $now->copy()->addSeconds(15); // Valid for 15 seconds

        $qr = MaQrSuKien::create([
            'su_kien_id' => $event->id,
            'ma_qr' => $token,
            'thoi_gian_hieu_luc_tu' => $now,
            'thoi_gian_hieu_luc_den' => $expiredAt,
            'trang_thai' => 'hoat_dong',
        ]);

        return response()->json([
            'token' => $token,
            'expires_in' => 15,
            'expired_at' => $expiredAt->toDateTimeString(),
        ]);
    }

    /**
     * Scan QR code and submit check-in request (called by Student).
     */
    public function checkin(Request $request)
    {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;

        if (!$sinhVien) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Chỉ tài khoản sinh viên mới được quét QR điểm danh.'], 403);
            }
            return back()->withErrors(['token' => 'Chỉ tài khoản sinh viên mới được quét QR điểm danh.']);
        }

        $request->validate([
            'token' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $qr = MaQrSuKien::where('ma_qr', $request->token)->first();

        if (!$qr) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Mã QR không hợp lệ.'], 400);
            }
            return back()->withErrors(['token' => 'Mã QR không hợp lệ.']);
        }

        if ($qr->trang_thai !== 'hoat_dong') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Mã QR đã hết hạn hiệu lực.'], 400);
            }
            return back()->withErrors(['token' => 'Mã QR đã hết hạn hiệu lực.']);
        }

        $now = Carbon::now();
        if ($now->gt($qr->thoi_gian_hieu_luc_den)) {
            $qr->update(['trang_thai' => 'het_han']);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Mã QR đã hết hạn hiệu lực (quá 15 giây).'], 400);
            }
            return back()->withErrors(['token' => 'Mã QR đã hết hạn hiệu lực (quá 15 giây).']);
        }

        // Check if student has already checked in or has a pending checkin
        $exists = DiemDanhSuKien::where('su_kien_id', $qr->su_kien_id)
            ->where('sinh_vien_id', $sinhVien->id)
            ->first();

        if ($exists) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Bạn đã gửi yêu cầu điểm danh cho sự kiện này trước đó.',
                    'status' => $exists->trang_thai_duyet
                ], 200);
            }
            return back()->with('success', 'Bạn đã gửi yêu cầu điểm danh cho sự kiện này trước đó. Trạng thái: ' . $exists->trang_thai_duyet);
        }

        $attendance = DiemDanhSuKien::create([
            'su_kien_id' => $qr->su_kien_id,
            'sinh_vien_id' => $sinhVien->id,
            'ma_qr_su_kien_id' => $qr->id,
            'thoi_gian_diem_danh' => $now,
            'dia_chi_ip' => $request->ip(),
            'vi_tri_lat' => $request->latitude,
            'vi_tri_lng' => $request->longitude,
            'trang_thai_duyet' => 'cho_duyet', // Pending organizer approval
            'loai_tham_gia' => 'nguoi_xem', // default type is audience
            'diem_thuong' => 0.00,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Quét mã thành công! Đã gửi yêu cầu điểm danh. Vui lòng chờ Ban tổ chức duyệt.',
                'attendance' => $attendance
            ]);
        }

        return back()->with('success', 'Quét mã thành công! Đã gửi yêu cầu điểm danh. Vui lòng chờ Ban tổ chức duyệt.');
    }

    /**
     * Approve student check-in (called by BTC).
     */
    public function approveAttendance(Request $request, $attendanceId)
    {
        $user = Auth::user();
        $attendance = DiemDanhSuKien::findOrFail($attendanceId);
        $event = SuKien::findOrFail($attendance->su_kien_id);

        if ($event->nguoi_tao_id !== $user->id && !$user->vaiTros->contains('ma_vai_tro', 'admin_he_thong')) {
            return response()->json(['message' => 'Bạn không phải là ban tổ chức sự kiện này.'], 403);
        }

        $request->validate([
            'hanh_dong' => 'required|in:duyet,tu_choi',
            'loai_tham_gia' => 'nullable|in:nguoi_xem,nguoi_choi',
            'diem_thuong' => 'nullable|numeric|min:0',
        ]);

        if ($request->hanh_dong === 'tu_choi') {
            $attendance->update([
                'trang_thai_duyet' => 'tu_choi',
                'nguoi_duyet_id' => $user->id,
                'thoi_gian_duyet' => Carbon::now(),
            ]);
            return response()->json(['message' => 'Đã từ chối yêu cầu điểm danh.']);
        }

        // Process approval
        $loaiThamGia = $request->input('loai_tham_gia', $attendance->loai_tham_gia);
        $diemThuong = $request->input('diem_thuong', $attendance->diem_thuong);

        $attendance->update([
            'trang_thai_duyet' => 'da_duyet',
            'loai_tham_gia' => $loaiThamGia,
            'diem_thuong' => $diemThuong,
            'nguoi_duyet_id' => $user->id,
            'thoi_gian_duyet' => Carbon::now(),
        ]);

        // Calculate training score to apply
        $scoreToApply = $event->diem_du_kien + $diemThuong;

        // Apply score to the student's sheet
        if ($event->tieu_chi_id) {
            $sinhVien = SinhVien::find($attendance->sinh_vien_id);
            $kyDanhGiaId = $event->ky_danh_gia_id;

            if ($sinhVien && $kyDanhGiaId) {
                // Find or create sheet
                $phieu = PhieuDanhGia::firstOrCreate(
                    ['sinh_vien_id' => $sinhVien->id, 'ky_danh_gia_id' => $kyDanhGiaId],
                    ['trang_thai' => 'chua_lam']
                );

                // Find detail record for criteria
                $detail = ChiTietDiemRenLuyen::firstOrCreate(
                    ['phieu_danh_gia_id' => $phieu->id, 'tieu_chi_id' => $event->tieu_chi_id]
                );

                // Add or set score
                $currentScore = $detail->diem_he_thong_goi_y ?: 0;
                $tieuChiMax = DB::table('tieu_chi')->where('id', $event->tieu_chi_id)->value('diem_toi_da');

                // Auto-accumulation of event points, capped at criteria max
                $newScore = min($tieuChiMax, $currentScore + $scoreToApply);

                $detail->update([
                    'diem_he_thong_goi_y' => $newScore,
                    'nguon_diem' => 'he_thong',
                ]);

                // Update total system score on the sheet
                $totalSystemScore = DB::table('chi_tiet_diem_ren_luyen')
                    ->where('phieu_danh_gia_id', $phieu->id)
                    ->sum('diem_he_thong_goi_y');

                $phieu->update([
                    'tong_diem_he_thong' => min(100.00, $totalSystemScore),
                ]);
            }
        }

        return response()->json([
            'message' => 'Phê duyệt điểm danh và cộng điểm rèn luyện thành công!',
            'attendance' => $attendance
        ]);
    }
}
