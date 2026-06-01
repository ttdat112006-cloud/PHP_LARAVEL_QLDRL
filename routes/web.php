<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\WebViewController;
use App\Http\Controllers\SuKienController;
use App\Http\Controllers\MinhChungController;
use App\Http\Controllers\StudentScoreController;
use App\Http\Controllers\QrCheckinController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Redirect home to login/dashboard
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        if (in_array('admin_he_thong', $roleCodes) || in_array('phong_ctsv', $roleCodes)) {
            return redirect('/pctsv');
        } elseif (in_array('co_van_hoc_tap', $roleCodes)) {
            return redirect('/advisor');
        } elseif (in_array('ban_can_su_lop', $roleCodes)) {
            return redirect('/monitor');
        } elseif (in_array('sinh_vien', $roleCodes)) {
            return redirect('/student');
        } elseif (in_array('don_vi_to_chuc', $roleCodes)) {
            return redirect('/btc');
        }
    }
    return redirect('/login');
});

// Authentication
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout']);

// Protected Web Routes
Route::middleware('auth')->group(function () {

    // Student Dashboard & Actions
    Route::get('/student', [WebViewController::class, 'studentDashboard']);
    Route::post('/student/events/{id}/register', [SuKienController::class, 'register']);
    Route::post('/student/checkin', [QrCheckinController::class, 'checkin']);
    Route::post('/student/claims', [MinhChungController::class, 'submitClaim']);
    Route::get('/student/sync-scores', function () {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;
        $kyDanhGia = DB::table('ky_danh_gia')->first();
        if ($sinhVien && $kyDanhGia) {
            return app(StudentScoreController::class)->syncScores($sinhVien->id, $kyDanhGia->id);
        }
        return back()->withErrors(['message' => 'Không thể đồng bộ điểm.']);
    });
    Route::post('/student/evaluate/submit', function (\Illuminate\Http\Request $request) {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;
        $kyDanhGia = DB::table('ky_danh_gia')->first();
        if ($sinhVien && $kyDanhGia) {
            $phieu = App\Models\PhieuDanhGia::firstOrCreate(
                ['sinh_vien_id' => $sinhVien->id, 'ky_danh_gia_id' => $kyDanhGia->id]
            );
            return app(StudentScoreController::class)->selfEvaluate($request, $phieu->id);
        }
        return back();
    });

    // Ban cán sự / Class Monitor Dashboard & Actions
    Route::get('/monitor', [WebViewController::class, 'monitorDashboard']);
    Route::post('/monitor/claims/{id}/approve', [MinhChungController::class, 'approveClaim']);
    Route::post('/monitor/sheets/{sheetId}/approve', [StudentScoreController::class, 'classApprove']);

    // Cố vấn học tập / Advisor Dashboard & Actions
    Route::get('/advisor', [WebViewController::class, 'advisorDashboard']);
    Route::post('/advisor/sheets/{sheetId}/approve', [StudentScoreController::class, 'advisorApprove']);

    // Phòng CTSV Dashboard & Actions
    Route::get('/pctsv', [WebViewController::class, 'pctsvDashboard']);
    Route::post('/events/{id}/approve', [SuKienController::class, 'approve']);
    Route::post('/pctsv/sheets/{sheetId}/approve', [StudentScoreController::class, 'pctsvApprove']);

    // General Claims Approval
    Route::post('/claims/{id}/approve', [MinhChungController::class, 'approveClaim']);

    // BTC Dashboard & Actions
    Route::get('/btc', [WebViewController::class, 'btcDashboard']);
    Route::post('/btc/events', [SuKienController::class, 'store']);
    Route::get('/events/{id}/qr', [QrCheckinController::class, 'generateQr']);

    // Shared detailed review page
    Route::get('/sheets/{sheetId}/review', [WebViewController::class, 'reviewSheet']);
});

