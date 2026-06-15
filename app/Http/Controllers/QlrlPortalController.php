<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class QlrlPortalController extends Controller
{
    public function student()
    {
        $guard = $this->guardSchema(['users', 'sinh_vien', 'dot_danh_gia', 'phieu_danh_gia', 'tieu_chi']);
        if ($guard) {
            return $guard;
        }

        $user = Auth::user();
        $student = DB::table('sinh_vien')->where('user_id', $user->id)->first();
        abort_if(! $student, 403);

        $dot = $this->activeDot();
        $phieu = $dot ? $this->ensurePhieu($dot->id, $student->id) : null;

        return view('qlrl.student', [
            'student' => $student,
            'dot' => $dot,
            'phieu' => $phieu,
            'criteria' => $dot && $phieu ? $this->criteriaWithScores($dot, $phieu->id) : collect(),
            'evidences' => $phieu ? DB::table('minh_chung')->where('phieu_id', $phieu->id)->latest('id')->get() : collect(),
            'complaints' => $phieu ? DB::table('khieu_nai')->where('phieu_id', $phieu->id)->latest('id')->get() : collect(),
        ]);
    }

    public function submitStudentScores(Request $request)
    {
        $request->validate([
            'dot_id' => 'required|integer|exists:dot_danh_gia,id',
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0|max:100',
            'ghi_chu_sv' => 'nullable|string|max:2000',
        ]);

        $student = DB::table('sinh_vien')->where('user_id', Auth::id())->first();
        abort_if(! $student, 403);

        $phieu = $this->ensurePhieu((int) $request->dot_id, $student->id);
        $total = 0;

        foreach ($request->input('scores', []) as $tcId => $score) {
            $score = (float) ($score ?? 0);
            $max = $this->maxScoreFor((int) $tcId, $phieu->dot_id);
            $score = min($score, $max);
            $total += $score;

            DB::table('chi_tiet_danh_gia')->updateOrInsert(
                ['phieu_id' => $phieu->id, 'tc_id' => (int) $tcId],
                [
                    'diem_sv' => $score,
                    'ghi_chu' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ],
            );
        }

        DB::table('phieu_danh_gia')->where('id', $phieu->id)->update([
            'tong_diem_sv' => min(100, $total),
            'trang_thai' => $this->enumValue('phieu_danh_gia', 'trang_thai', 1, 'Đã nộp'),
            'ngay_nop' => now(),
            'ghi_chu_sv' => $request->ghi_chu_sv,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã nộp phiếu đánh giá rèn luyện.');
    }

    public function submitEvidence(Request $request)
    {
        $request->validate([
            'phieu_id' => 'required|integer|exists:phieu_danh_gia,id',
            'tc_id' => 'required|integer|exists:tieu_chi,id',
            'file' => 'required|file|max:5120',
            'mo_ta' => 'nullable|string|max:2000',
        ]);

        $student = DB::table('sinh_vien')->where('user_id', Auth::id())->first();
        $phieu = DB::table('phieu_danh_gia')->where('id', $request->phieu_id)->first();
        abort_if(! $student || ! $phieu || (int) $phieu->sv_id !== (int) $student->id, 403);

        $file = $request->file('file');
        $path = $file->store('minh_chung', 'public');

        DB::table('minh_chung')->insert([
            'phieu_id' => $phieu->id,
            'tc_id' => $request->tc_id,
            'ten_file' => $file->getClientOriginalName(),
            'duong_dan' => Storage::url($path),
            'loai_file' => $file->getClientMimeType(),
            'kich_thuoc' => $file->getSize(),
            'mo_ta' => $request->mo_ta,
            'trang_thai' => $this->enumValue('minh_chung', 'trang_thai', 0, 'Chờ duyệt'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã gửi minh chứng.');
    }

    public function submitComplaint(Request $request)
    {
        $request->validate([
            'phieu_id' => 'required|integer|exists:phieu_danh_gia,id',
            'tc_id' => 'nullable|integer|exists:tieu_chi,id',
            'noi_dung' => 'required|string|max:3000',
            'diem_de_nghi' => 'nullable|numeric|min:0|max:100',
        ]);

        $student = DB::table('sinh_vien')->where('user_id', Auth::id())->first();
        $phieu = DB::table('phieu_danh_gia')->where('id', $request->phieu_id)->first();
        abort_if(! $student || ! $phieu || (int) $phieu->sv_id !== (int) $student->id, 403);

        DB::table('khieu_nai')->insert([
            'phieu_id' => $phieu->id,
            'sv_id' => $student->id,
            'tc_id' => $request->tc_id,
            'noi_dung' => $request->noi_dung,
            'diem_de_nghi' => $request->diem_de_nghi,
            'trang_thai' => $this->enumValue('khieu_nai', 'trang_thai', 0, 'Chờ xử lý'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã gửi khiếu nại.');
    }

    public function advisor()
    {
        $guard = $this->guardSchema(['users', 'co_van_hoc_tap', 'phan_cong_co_van', 'phieu_danh_gia']);
        if ($guard) {
            return $guard;
        }

        $advisor = DB::table('co_van_hoc_tap')->where('user_id', Auth::id())->first();
        abort_if(! $advisor, 403);

        $classIds = DB::table('phan_cong_co_van')
            ->where('co_van_id', $advisor->id)
            ->where('trang_thai', true)
            ->pluck('lop_id');

        $sheets = DB::table('phieu_danh_gia')
            ->join('sinh_vien', 'phieu_danh_gia.sv_id', '=', 'sinh_vien.id')
            ->leftJoin('lop', 'sinh_vien.lop_id', '=', 'lop.id')
            ->whereIn('sinh_vien.lop_id', $classIds)
            ->select('phieu_danh_gia.*', 'sinh_vien.ho_ten', 'sinh_vien.ma_sv', 'lop.ma_lop')
            ->latest('phieu_danh_gia.id')
            ->get();

        return view('qlrl.advisor', [
            'advisor' => $advisor,
            'sheets' => $sheets,
        ]);
    }

    public function approveAdvisor(Request $request, int $phieuId)
    {
        $request->validate([
            'scores' => 'nullable|array',
            'scores.*' => 'nullable|numeric|min:0|max:100',
            'ghi_chu_cv' => 'nullable|string|max:2000',
        ]);

        $this->assertAdvisorCanAccess($phieuId);
        $details = DB::table('chi_tiet_danh_gia')->where('phieu_id', $phieuId)->get();
        $total = 0;

        foreach ($details as $detail) {
            $score = $request->input('scores.'.$detail->tc_id, $detail->diem_sv ?? 0);
            $score = (float) $score;
            $total += $score;

            DB::table('chi_tiet_danh_gia')->where('id', $detail->id)->update([
                'diem_cv' => $score,
                'updated_at' => now(),
            ]);
        }

        DB::table('phieu_danh_gia')->where('id', $phieuId)->update([
            'tong_diem_cv' => min(100, $total),
            'trang_thai' => $this->enumValue('phieu_danh_gia', 'trang_thai', 2, 'CV đã duyệt'),
            'ngay_cv_duyet' => now(),
            'cv_duyet_boi' => Auth::id(),
            'ghi_chu_cv' => $request->ghi_chu_cv,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã duyệt phiếu cấp cố vấn.');
    }

    public function pctsv()
    {
        $guard = $this->guardSchema(['phieu_danh_gia', 'dot_danh_gia']);
        if ($guard) {
            return $guard;
        }

        $this->authorizeCtsv();

        return view('qlrl.ctsv', [
            'dots' => DB::table('dot_danh_gia')->latest('id')->get(),
            'sheets' => DB::table('phieu_danh_gia')
                ->join('sinh_vien', 'phieu_danh_gia.sv_id', '=', 'sinh_vien.id')
                ->select('phieu_danh_gia.*', 'sinh_vien.ho_ten', 'sinh_vien.ma_sv')
                ->latest('phieu_danh_gia.id')
                ->get(),
            'evidences' => Schema::hasTable('minh_chung') ? DB::table('minh_chung')->latest('id')->get() : collect(),
            'complaints' => Schema::hasTable('khieu_nai') ? DB::table('khieu_nai')->latest('id')->get() : collect(),
        ]);
    }

    public function approveCtsv(Request $request, int $phieuId)
    {
        $this->authorizeCtsv();

        $request->validate(['ghi_chu_ctsv' => 'nullable|string|max:2000']);

        $details = DB::table('chi_tiet_danh_gia')->where('phieu_id', $phieuId)->get();
        $total = 0;

        foreach ($details as $detail) {
            $score = (float) ($detail->diem_cv ?? $detail->diem_sv ?? 0);
            $total += $score;
            DB::table('chi_tiet_danh_gia')->where('id', $detail->id)->update([
                'diem_cuoi' => $score,
                'updated_at' => now(),
            ]);
        }

        $phieu = DB::table('phieu_danh_gia')->where('id', $phieuId)->first();
        $rank = $this->rank($phieu?->dot_id, $total);

        DB::table('phieu_danh_gia')->where('id', $phieuId)->update([
            'tong_diem_cuoi' => min(100, $total),
            'xep_loai' => $rank,
            'trang_thai' => $this->enumValue('phieu_danh_gia', 'trang_thai', 3, 'CTSV đã duyệt'),
            'ngay_ctsv_duyet' => now(),
            'ctsv_duyet_boi' => Auth::id(),
            'ghi_chu_ctsv' => $request->ghi_chu_ctsv,
            'updated_at' => now(),
        ]);

        if (Schema::hasTable('duyet_diem_cuoi_cung')) {
            DB::table('duyet_diem_cuoi_cung')->insert([
                'phieu_id' => $phieuId,
                'diem_truoc' => $phieu?->tong_diem_cuoi,
                'diem_sau' => min(100, $total),
                'xep_loai_truoc' => $phieu?->xep_loai,
                'xep_loai_sau' => $rank,
                'duyet_boi' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Đã duyệt điểm cuối cùng.');
    }

    public function resolveEvidence(Request $request, int $id)
    {
        $this->authorizeCtsv();

        $request->validate([
            'trang_thai' => 'required|string',
            'ghi_chu_duyet' => 'nullable|string|max:2000',
        ]);

        DB::table('minh_chung')->where('id', $id)->update([
            'trang_thai' => $request->trang_thai,
            'duyet_boi' => Auth::id(),
            'ngay_duyet' => now(),
            'ghi_chu_duyet' => $request->ghi_chu_duyet,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã cập nhật minh chứng.');
    }

    public function resolveComplaint(Request $request, int $id)
    {
        $this->authorizeCtsv();

        $request->validate([
            'trang_thai' => 'required|string',
            'ket_qua_xu_ly' => 'nullable|string|max:3000',
        ]);

        DB::table('khieu_nai')->where('id', $id)->update([
            'trang_thai' => $request->trang_thai,
            'ket_qua_xu_ly' => $request->ket_qua_xu_ly,
            'xu_ly_boi' => Auth::id(),
            'ngay_xu_ly' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã xử lý khiếu nại.');
    }

    private function guardSchema(array $tables)
    {
        $missing = collect($tables)->reject(fn (string $table) => Schema::hasTable($table))->values();

        if ($missing->isEmpty()) {
            return null;
        }

        return view('qlrl.schema-missing', ['missing' => $missing]);
    }

    private function authorizeCtsv(): void
    {
        $user = Auth::user();
        $roleCode = $user?->role?->ma_role;

        if ($roleCode === 'ADMIN') {
            return;
        }

        $hasProfile = Schema::hasTable('can_bo_ctsv')
            && DB::table('can_bo_ctsv')->where('user_id', Auth::id())->where('trang_thai', true)->exists();

        abort_unless($roleCode === 'CTSV' && $hasProfile, 403);
    }

    private function activeDot(): ?object
    {
        return DB::table('dot_danh_gia')
            ->orderByRaw('FIELD(trang_thai, ?, ?, ?, ?) ASC', [
                $this->enumValue('dot_danh_gia', 'trang_thai', 1, 'Đang mở'),
                $this->enumValue('dot_danh_gia', 'trang_thai', 0, 'Chưa mở'),
                $this->enumValue('dot_danh_gia', 'trang_thai', 2, 'Đã đóng'),
                $this->enumValue('dot_danh_gia', 'trang_thai', 3, 'Đã khóa'),
            ])
            ->latest('id')
            ->first();
    }

    private function ensurePhieu(int $dotId, int $studentId): object
    {
        $existing = DB::table('phieu_danh_gia')
            ->where('dot_id', $dotId)
            ->where('sv_id', $studentId)
            ->first();

        if ($existing) {
            return $existing;
        }

        $id = DB::table('phieu_danh_gia')->insertGetId([
            'dot_id' => $dotId,
            'sv_id' => $studentId,
            'trang_thai' => $this->enumValue('phieu_danh_gia', 'trang_thai', 0, 'Chưa nộp'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('phieu_danh_gia')->where('id', $id)->first();
    }

    private function criteriaWithScores(object $dot, int $phieuId)
    {
        return DB::table('tieu_chi')
            ->leftJoin('bo_tieu_chi', 'tieu_chi.bo_tc_id', '=', 'bo_tieu_chi.id')
            ->leftJoin('diem_toi_da', function ($join) use ($dot): void {
                $join->on('diem_toi_da.tc_id', '=', 'tieu_chi.id')
                    ->where('diem_toi_da.hoc_ky', '=', $dot->hoc_ky);
            })
            ->leftJoin('chi_tiet_danh_gia', function ($join) use ($phieuId): void {
                $join->on('chi_tiet_danh_gia.tc_id', '=', 'tieu_chi.id')
                    ->where('chi_tiet_danh_gia.phieu_id', '=', $phieuId);
            })
            ->where('tieu_chi.trang_thai', true)
            ->select(
                'tieu_chi.*',
                'bo_tieu_chi.ten_btc',
                DB::raw('COALESCE(diem_toi_da.diem_max, 10) as diem_max'),
                'chi_tiet_danh_gia.diem_sv',
                'chi_tiet_danh_gia.diem_cv',
                'chi_tiet_danh_gia.diem_cuoi',
            )
            ->orderBy('bo_tieu_chi.thu_tu')
            ->orderBy('tieu_chi.thu_tu')
            ->get();
    }

    private function maxScoreFor(int $tcId, int $dotId): float
    {
        $dot = DB::table('dot_danh_gia')->where('id', $dotId)->first();
        if (! $dot) {
            return 100;
        }

        return (float) (DB::table('diem_toi_da')
            ->where('tc_id', $tcId)
            ->where('hoc_ky', $dot->hoc_ky)
            ->value('diem_max') ?? 10);
    }

    private function assertAdvisorCanAccess(int $phieuId): void
    {
        $advisor = DB::table('co_van_hoc_tap')->where('user_id', Auth::id())->first();
        abort_if(! $advisor, 403);

        $phieu = DB::table('phieu_danh_gia')
            ->join('sinh_vien', 'phieu_danh_gia.sv_id', '=', 'sinh_vien.id')
            ->where('phieu_danh_gia.id', $phieuId)
            ->select('sinh_vien.lop_id')
            ->first();

        $allowed = DB::table('phan_cong_co_van')
            ->where('co_van_id', $advisor->id)
            ->where('lop_id', $phieu?->lop_id)
            ->exists();

        abort_if(! $allowed, 403);
    }

    private function rank(?int $dotId, float $score): string
    {
        $rule = $dotId
            ? DB::table('dot_danh_gia')
                ->join('quy_tac_tinh_diem', 'dot_danh_gia.quy_tac_id', '=', 'quy_tac_tinh_diem.id')
                ->where('dot_danh_gia.id', $dotId)
                ->select('quy_tac_tinh_diem.*')
                ->first()
            : null;

        $excellent = (float) ($rule->nguong_xuat_sac ?? 90);
        $good = (float) ($rule->nguong_tot ?? 80);
        $fair = (float) ($rule->nguong_kha ?? 65);
        $average = (float) ($rule->nguong_tb ?? 50);

        return match (true) {
            $score >= $excellent => $this->enumValue('phieu_danh_gia', 'xep_loai', 0, 'Xuất sắc'),
            $score >= $good => $this->enumValue('phieu_danh_gia', 'xep_loai', 1, 'Tốt'),
            $score >= $fair => $this->enumValue('phieu_danh_gia', 'xep_loai', 2, 'Khá'),
            $score >= $average => $this->enumValue('phieu_danh_gia', 'xep_loai', 3, 'Trung bình'),
            default => $this->enumValue('phieu_danh_gia', 'xep_loai', 4, 'Yếu'),
        };
    }

    private function enumValue(string $table, string $column, int $index, string $fallback): string
    {
        try {
            $definition = DB::selectOne("SHOW COLUMNS FROM `$table` LIKE ?", [$column]);
            preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $definition?->Type ?? '', $matches);

            return stripslashes($matches[1][$index] ?? $fallback);
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
