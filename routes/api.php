<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuKienController;
use App\Http\Controllers\QrCheckinController;
use App\Http\Controllers\MinhChungController;
use App\Http\Controllers\StudentScoreController;

// Public Auth routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'user' => $request->user(),
            'roles' => $request->user()->vaiTros->pluck('ma_vai_tro')->toArray(),
            'sinh_vien' => $request->user()->sinhVien,
            'nhan_su' => $request->user()->nhanSu,
        ]);
    });

    // 1. Events / Posts
    Route::get('/events', [SuKienController::class, 'index']);
    Route::post('/events', [SuKienController::class, 'store']);
    Route::post('/events/{id}/approve', [SuKienController::class, 'approve']);
    Route::post('/events/{id}/register', [SuKienController::class, 'register']);

    // 2. Dynamic QR check-in
    Route::get('/events/{id}/qr', [QrCheckinController::class, 'generateQr']);
    Route::post('/checkin', [QrCheckinController::class, 'checkin']);
    Route::post('/attendance/{id}/approve', [QrCheckinController::class, 'approveAttendance']);

    // 3. Claims / Minh chung
    Route::post('/claims', [MinhChungController::class, 'submitClaim']);
    Route::post('/claims/{id}/approve', [MinhChungController::class, 'approveClaim']);

    // 4. Score sheets & Workflow
    Route::post('/students/{sinhVienId}/sync-scores/{kyDanhGiaId}', [StudentScoreController::class, 'syncScores']);
    Route::post('/sheets/{sheetId}/self-evaluate', [StudentScoreController::class, 'selfEvaluate']);
    Route::post('/sheets/{sheetId}/class-approve', [StudentScoreController::class, 'classApprove']);
    Route::post('/sheets/{sheetId}/advisor-approve', [StudentScoreController::class, 'advisorApprove']);
    Route::post('/sheets/{sheetId}/pctsv-approve', [StudentScoreController::class, 'pctsvApprove']);
});
