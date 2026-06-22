<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\CobanFeatureController;
use App\Http\Controllers\CtsvController;
use App\Http\Controllers\EventWorkflowController;
use App\Http\Controllers\SecureQrAttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TrungCapFeatureController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────
// PUBLIC
// ──────────────────────────────────────────────────────────

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role?->ma_role) {
            'ADMIN' => redirect('/admin'),
            'CTSV' => redirect('/ctsv'),
            'CV' => redirect('/advisor'),
            default => redirect('/student'),
        };
    }

    return redirect()->route('login');
});

// ──────────────────────────────────────────────────────────
// AUTH
// ──────────────────────────────────────────────────────────

Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

// ──────────────────────────────────────────────────────────
// ADMIN
// ──────────────────────────────────────────────────────────

Route::prefix('admin')->middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    // Cơ cấu đào tạo
    Route::get('/khoa', [AdminController::class, 'khoas'])->name('admin.khoa');
    Route::post('/khoa', [AdminController::class, 'storeKhoa'])->name('admin.khoa.store');
    Route::put('/khoa/{id}', [AdminController::class, 'updateKhoa'])->name('admin.khoa.update');

    Route::get('/lop', [AdminController::class, 'lops'])->name('admin.lop');
    Route::post('/lop', [AdminController::class, 'storeLop'])->name('admin.lop.store');

    Route::get('/nam-hoc', [CobanFeatureController::class, 'namHocIndex'])->name('admin.nam_hoc');
    Route::post('/nam-hoc', [CobanFeatureController::class, 'storeNamHoc'])->name('admin.nam_hoc.store');
    Route::post('/hoc-ky', [CobanFeatureController::class, 'storeHocKy'])->name('admin.hoc_ky.store');
    Route::get('/xep-loai', [TrungCapFeatureController::class, 'cauHinhXepLoaiIndex'])->name('admin.xep_loai');
    Route::post('/xep-loai', [TrungCapFeatureController::class, 'storeCauHinhXepLoai'])->name('admin.xep_loai.store');

    Route::get('/import-sinh-vien', [CobanFeatureController::class, 'importSinhVienIndex'])->name('admin.import_sv');
    Route::post('/import-sinh-vien', [CobanFeatureController::class, 'importSinhVien'])->name('admin.import_sv.store');

    // Cố vấn + phân công
    Route::get('/co-van', [AdminController::class, 'coVans'])->name('admin.co_van');
    Route::post('/co-van', [AdminController::class, 'storeCoVan'])->name('admin.co_van.store');

    Route::get('/phan-cong', [AdminController::class, 'phanCong'])->name('admin.phan_cong');
    Route::post('/phan-cong', [AdminController::class, 'storePhanCong'])->name('admin.phan_cong.store');

    // CLB
    Route::get('/clb', [AdminController::class, 'clbs'])->name('admin.clb');
    Route::post('/clb', [AdminController::class, 'storeClb'])->name('admin.clb.store');

    // Tiêu chí
    Route::get('/bo-tieu-chi', [AdminController::class, 'boTieuChis'])->name('admin.bo_tc');
    Route::post('/bo-tieu-chi', [AdminController::class, 'storeBoTieuChi'])->name('admin.bo_tc.store');
    Route::get('/tieu-chi', [AdminController::class, 'tieuChis'])->name('admin.tc');
    Route::post('/tieu-chi', [AdminController::class, 'storeTieuChi'])->name('admin.tc.store');

    // Quy tắc tính điểm
    Route::get('/quy-tac', [AdminController::class, 'quyTacs'])->name('admin.quy_tac');
    Route::post('/quy-tac', [AdminController::class, 'storeQuyTac'])->name('admin.quy_tac.store');

    // Đợt đánh giá
    Route::get('/dot-danh-gia', [AdminController::class, 'dotDanhGias'])->name('admin.dot');
    Route::post('/dot-danh-gia', [AdminController::class, 'storeDotDanhGia'])->name('admin.dot.store');

    // Bộ phận
    Route::get('/bo-phan', [AdminController::class, 'boPhan'])->name('admin.bo_phan');
    Route::post('/bo-phan', [AdminController::class, 'storeBoPhan'])->name('admin.bo_phan.store');
    Route::post('/bo-phan/gan-user', [AdminController::class, 'ganUserBoPhan'])->name('admin.bo_phan.gan_user');

    // Thông báo
    Route::get('/thong-bao', [AdminController::class, 'thongBaos'])->name('admin.thong_bao');
    Route::post('/thong-bao', [AdminController::class, 'storeThongBao'])->name('admin.thong_bao.store');

    // Nhật ký hệ thống
    Route::get('/nhat-ky', [AdminController::class, 'nhatKy'])->name('admin.nhat_ky');
});

// ──────────────────────────────────────────────────────────
// CTSV
// ──────────────────────────────────────────────────────────

Route::prefix('admin')->middleware(['auth', 'role:ADMIN,CTSV,SV'])->group(function () {
    Route::get('/su-kien', [EventWorkflowController::class, 'index'])->name('admin.su_kien');
    Route::post('/su-kien', [EventWorkflowController::class, 'store'])->name('admin.su_kien.store');
    Route::post('/su-kien/{id}/gui-duyet', [EventWorkflowController::class, 'submit'])->name('admin.su_kien.submit');
    Route::post('/su-kien/{id}/xet-duyet', [EventWorkflowController::class, 'review'])->name('admin.su_kien.review');
    Route::post('/su-kien/{id}/giam-sat', [EventWorkflowController::class, 'assignSupervisor'])->name('admin.su_kien.supervisor');
    Route::post('/su-kien/{id}/trang-thai', [EventWorkflowController::class, 'transition'])->name('admin.su_kien.transition');
    Route::post('/su-kien/{id}/cau-hinh-diem', [EventWorkflowController::class, 'configureScore'])->name('admin.su_kien.score_config');
    Route::post('/su-kien/{id}/nguoi-tham-gia', [EventWorkflowController::class, 'addParticipant'])->name('admin.su_kien.participant');
    Route::post('/su-kien/{eventId}/nguoi-tham-gia/{participantId}', [EventWorkflowController::class, 'confirmParticipant'])->name('admin.su_kien.participant.confirm');
    Route::post('/su-kien/{id}/lap-de-xuat-diem', [EventWorkflowController::class, 'generateScoreProposals'])->name('admin.su_kien.score_generate');
    Route::post('/su-kien/{id}/duyet-diem', [EventWorkflowController::class, 'approveScoreProposals'])->name('admin.su_kien.score_approve');
    Route::get('/su-kien/{eventId}/qr', [SecureQrAttendanceController::class, 'present'])->name('admin.su_kien.qr.present');
    Route::post('/su-kien/{eventId}/qr', [SecureQrAttendanceController::class, 'generate'])->name('admin.su_kien.qr.generate');
    Route::get('/su-kien/{eventId}/diem-danh', [SecureQrAttendanceController::class, 'review'])->name('admin.su_kien.attendance.review');
    Route::get('/diem-danh/{attendanceId}/anh', [SecureQrAttendanceController::class, 'photo'])->name('admin.su_kien.attendance.photo');
    Route::post('/diem-danh/{attendanceId}/xu-ly', [SecureQrAttendanceController::class, 'decide'])->name('admin.su_kien.attendance.decide');
});
Route::prefix('ctsv')->middleware(['auth', 'role:CTSV,ADMIN'])->group(function () {
    Route::get('/', [CtsvController::class, 'dashboard'])->name('ctsv.dashboard');

    // Đợt đánh giá
    Route::get('/dot', [CtsvController::class, 'dotIndex'])->name('ctsv.dot');
    Route::post('/dot/{id}/toggle', [CtsvController::class, 'toggleDot'])->name('ctsv.dot.toggle');
    Route::post('/dot/{id}/gia-han', [CtsvController::class, 'giaHan'])->name('ctsv.dot.gia_han');
    Route::post('/dot/{id}/khoa-ket-qua', [CtsvController::class, 'khoaKetQua'])->name('ctsv.dot.khoa');

    // Phiếu đánh giá
    Route::get('/phieu', [CtsvController::class, 'phieuIndex'])->name('ctsv.phieu');
    Route::get('/phieu/{id}', [CtsvController::class, 'phieuShow'])->name('ctsv.phieu.show');
    Route::post('/phieu/{id}/duyet', [CtsvController::class, 'duyet'])->name('ctsv.phieu.duyet');
    Route::post('/phieu/{id}/tra-ve', [CtsvController::class, 'traVePhieu'])->name('ctsv.phieu.tra_ve');
    Route::post('/phieu/{id}/khoa', [TrungCapFeatureController::class, 'khoaPhieu'])->name('ctsv.phieu.khoa');
    Route::post('/phieu/{id}/mo-khoa', [TrungCapFeatureController::class, 'moKhoaPhieu'])->name('ctsv.phieu.mo_khoa');

    // Minh chứng
    Route::get('/minh-chung', [CtsvController::class, 'minhChungIndex'])->name('ctsv.mc');
    Route::post('/minh-chung/{id}/duyet', [CtsvController::class, 'duyetMinhChung'])->name('ctsv.mc.duyet');

    // Khiếu nại
    Route::get('/khieu-nai', [CtsvController::class, 'khieuNaiIndex'])->name('ctsv.kn');
    Route::post('/khieu-nai/{id}', [CtsvController::class, 'xuLyKhieuNai'])->name('ctsv.kn.xu_ly');
    Route::get('/khieu-nai-thoi-gian', [TrungCapFeatureController::class, 'thoiGianKhieuNaiIndex'])->name('ctsv.kn.thoi_gian');
    Route::post('/khieu-nai-thoi-gian', [TrungCapFeatureController::class, 'storeThoiGianKhieuNai'])->name('ctsv.kn.thoi_gian.store');

    // Báo cáo
    Route::get('/bao-cao', [CtsvController::class, 'baoCao'])->name('ctsv.bao_cao');
    Route::get('/bao-cao/export', [CobanFeatureController::class, 'exportBaoCao'])->name('ctsv.bao_cao.export');
});

// ──────────────────────────────────────────────────────────
// CỐ VẤN HỌC TẬP (ADVISOR)
// ──────────────────────────────────────────────────────────

Route::prefix('advisor')->middleware(['auth', 'role:CV,CTSV,ADMIN'])->group(function () {
    Route::get('/', [AdvisorController::class, 'dashboard'])->name('advisor.dashboard');
    Route::get('/phieu/{id}', [AdvisorController::class, 'phieuShow'])->name('advisor.phieu.show');
    Route::post('/phieu/{id}/bcs-xac-nhan', [TrungCapFeatureController::class, 'banCanSuXacNhan'])->name('advisor.phieu.bcs');
    Route::post('/phieu/{id}/duyet', [AdvisorController::class, 'duyet'])->name('advisor.phieu.duyet');
    Route::post('/phieu/{id}/tra-ve', [AdvisorController::class, 'traVe'])->name('advisor.phieu.tra_ve');
    Route::get('/khieu-nai', [AdvisorController::class, 'khieuNaiIndex'])->name('advisor.kn');
});

// ──────────────────────────────────────────────────────────
// SINH VIÊN
// ──────────────────────────────────────────────────────────

Route::prefix('student')->middleware(['auth', 'role:SV,CV,CTSV,ADMIN'])->group(function () {
    Route::get('/', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::post('/self-evaluate', [StudentController::class, 'selfEvaluate'])->name('student.evaluate');
    Route::post('/nop-phieu', [StudentController::class, 'nopPhieu'])->name('student.nop');
    Route::post('/minh-chung', [StudentController::class, 'uploadMinhChung'])->name('student.mc');
    Route::post('/minh-chung/{id}/nop-lai', [StudentController::class, 'nopLaiMinhChung'])->name('student.mc.nop_lai');
    Route::post('/khieu-nai', [StudentController::class, 'guiKhieuNai'])->name('student.kn');
    Route::get('/qr-checkin', [SecureQrAttendanceController::class, 'show'])->name('student.qr.show');
    Route::post('/qr-checkin/{attendanceId}', [SecureQrAttendanceController::class, 'confirm'])->name('student.qr.confirm');
});
