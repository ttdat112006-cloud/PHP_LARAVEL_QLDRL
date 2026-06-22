<?php

namespace App\Http\Controllers;

use App\Models\EventAttendance;
use App\Models\QrEventToken;
use App\Models\SuKien;
use App\Models\ThamGiaSuKien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SecureQrAttendanceController extends Controller
{
    public function present(int $eventId)
    {
        $event = SuKien::findOrFail($eventId);
        $this->assertCanSupervise($event);

        return view('admin.su_kien.qr-present', compact('event'));
    }

    public function generate(int $eventId)
    {
        $event = SuKien::findOrFail($eventId);
        $this->assertCanSupervise($event);

        abort_unless($event->trang_thai_quy_trinh === 'Đang diễn ra', 422, 'Chỉ mở QR khi sự kiện đang diễn ra.');

        QrEventToken::where('su_kien_id', $event->id)
            ->where('trang_thai', 'Hoạt động')
            ->update(['trang_thai' => 'Hết hạn']);

        $token = QrEventToken::create([
            'su_kien_id' => $event->id,
            'ma_qr' => Str::random(48),
            'thoi_gian_hieu_luc_tu' => now(),
            'thoi_gian_hieu_luc_den' => now()->addSeconds(10),
            'trang_thai' => 'Hoạt động',
            'tao_boi' => Auth::id(),
        ]);

        return response()->json([
            'checkin_url' => route('student.qr.show', ['token' => $token->ma_qr]),
            'expires_in' => 10,
            'expired_at' => $token->thoi_gian_hieu_luc_den->toIso8601String(),
        ]);
    }

    public function show(Request $request)
    {
        $student = Auth::user()?->sinhVien;
        abort_unless($student, 403, 'Chỉ sinh viên được điểm danh.');

        $token = QrEventToken::with('suKien')->where('ma_qr', $request->string('token'))->firstOrFail();
        abort_unless($token->trang_thai === 'Hoạt động' && now()->lte($token->thoi_gian_hieu_luc_den), 410, 'Mã QR đã hết hạn.');
        abort_unless($token->suKien?->trang_thai_quy_trinh === 'Đang diễn ra', 422, 'Sự kiện không ở trạng thái điểm danh.');

        $attendance = EventAttendance::where('su_kien_id', $token->su_kien_id)
            ->where('sinh_vien_id', $student->id)
            ->first();

        if (! $attendance) {
            $attendance = EventAttendance::create([
                'su_kien_id' => $token->su_kien_id,
                'sinh_vien_id' => $student->id,
                'ma_qr_su_kien_id' => $token->id,
                'thoi_gian_quet' => now(),
                'han_xac_nhan' => now()->addMinute(),
                'dia_chi_ip' => $request->ip(),
                'trang_thai_duyet' => 'Chờ chụp ảnh',
            ]);
        } elseif ($attendance->trang_thai_duyet === 'Chờ chụp ảnh' && now()->gt($attendance->han_xac_nhan)) {
            $attendance->update([
                'ma_qr_su_kien_id' => $token->id,
                'thoi_gian_quet' => now(),
                'han_xac_nhan' => now()->addMinute(),
                'dia_chi_ip' => $request->ip(),
            ]);
        }

        if ($attendance->trang_thai_duyet !== 'Chờ chụp ảnh') {
            return view('student.qr-attendance-result', compact('attendance'));
        }

        return view('student.qr-attendance-confirm', [
            'attendance' => $attendance,
            'event' => $token->suKien,
        ]);
    }

    public function confirm(Request $request, int $attendanceId)
    {
        $student = Auth::user()?->sinhVien;
        abort_unless($student, 403);

        $attendance = EventAttendance::where('sinh_vien_id', $student->id)->findOrFail($attendanceId);
        abort_unless($attendance->trang_thai_duyet === 'Chờ chụp ảnh', 422, 'Yêu cầu điểm danh đã được gửi.');
        abort_unless(now()->lte($attendance->han_xac_nhan), 410, 'Đã quá 60 giây xác nhận sau khi quét QR.');

        $data = $request->validate([
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:4096',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'consent' => 'accepted',
        ]);

        $path = $request->file('photo')->store("attendance/{$attendance->su_kien_id}", 'local');
        $attendance->update([
            'anh_xac_nhan' => $path,
            'thoi_gian_xac_nhan' => now(),
            'vi_tri_lat' => $data['latitude'] ?? null,
            'vi_tri_lng' => $data['longitude'] ?? null,
            'trang_thai_duyet' => 'Chờ giám sát duyệt',
        ]);

        return view('student.qr-attendance-result', compact('attendance'));
    }

    public function review(int $eventId)
    {
        $event = SuKien::findOrFail($eventId);
        $this->assertCanSupervise($event);

        $attendances = EventAttendance::with('sinhVien.user')
            ->where('su_kien_id', $event->id)
            ->latest('thoi_gian_quet')
            ->paginate(20);

        return view('admin.su_kien.attendance-review', compact('event', 'attendances'));
    }

    public function photo(int $attendanceId): BinaryFileResponse
    {
        $attendance = EventAttendance::with('suKien')->findOrFail($attendanceId);
        $this->assertCanSupervise($attendance->suKien);
        abort_unless($attendance->anh_xac_nhan && Storage::disk('local')->exists($attendance->anh_xac_nhan), 404);

        return response()->file(Storage::disk('local')->path($attendance->anh_xac_nhan), [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function decide(Request $request, int $attendanceId)
    {
        $attendance = EventAttendance::with('suKien')->findOrFail($attendanceId);
        $this->assertCanSupervise($attendance->suKien);

        $data = $request->validate([
            'decision' => 'required|in:approve,reject',
            'note' => 'nullable|string|max:1000',
        ]);
        abort_unless($attendance->trang_thai_duyet === 'Chờ giám sát duyệt', 422, 'Hồ sơ chưa sẵn sàng hoặc đã được xử lý.');

        $approved = $data['decision'] === 'approve';
        $attendance->update([
            'trang_thai_duyet' => $approved ? 'Đã xác nhận' : 'Từ chối',
            'nguoi_duyet_id' => Auth::id(),
            'thoi_gian_duyet' => now(),
            'ghi_chu_duyet' => $data['note'] ?? null,
        ]);

        ThamGiaSuKien::updateOrCreate(
            ['sk_id' => $attendance->su_kien_id, 'sv_id' => $attendance->sinh_vien_id],
            ['xac_nhan' => $approved, 'ghi_chu' => $data['note'] ?? 'Xác nhận qua QR và ảnh tại chỗ']
        );

        return back()->with('success', $approved ? 'Đã xác nhận điểm danh.' : 'Đã từ chối điểm danh.');
    }

    private function assertCanSupervise(SuKien $event): void
    {
        $role = Auth::user()?->role?->ma_role;
        $allowed = in_array($role, ['ADMIN', 'CTSV'], true)
            || $event->nguoi_giam_sat_id === Auth::id()
            || $event->created_by === Auth::id();

        abort_unless($allowed, 403, 'Bạn không có quyền giám sát sự kiện này.');
    }
}
