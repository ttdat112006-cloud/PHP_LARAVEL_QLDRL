<?php

namespace App\Services;

use App\Models\DotDanhGia;
use App\Models\NhatKyHeThong;
use App\Models\PhieuDanhGia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PhieuDanhGiaService
{
    /**
     * Lấy hoặc tạo phiếu đánh giá cho sinh viên trong đợt.
     */
    public function ensurePhieu(int $dotId, int $svId): PhieuDanhGia
    {
        $defaults = ['trang_thai' => PhieuDanhGia::TRANG_THAI_CHUA_NOP];

        if (Schema::hasColumn('phieu_danh_gia', 'trang_thai_quy_trinh')) {
            $defaults['trang_thai_quy_trinh'] = PhieuDanhGia::QUY_TRINH_TAM_TINH;
        }

        return PhieuDanhGia::firstOrCreate(
            ['dot_id' => $dotId, 'sv_id' => $svId],
            $defaults
        );
    }

    /**
     * Tính tổng điểm sinh viên từ chi_tiet_danh_gia.
     */
    public function tinhTongDiemSv(int $phieuId): float
    {
        return (float) DB::table('chi_tiet_danh_gia')
            ->where('phieu_id', $phieuId)
            ->sum('diem_sv');
    }

    /**
     * Tính tổng điểm cố vấn từ chi_tiet_danh_gia.
     */
    public function tinhTongDiemCv(int $phieuId): float
    {
        return (float) DB::table('chi_tiet_danh_gia')
            ->where('phieu_id', $phieuId)
            ->sum('diem_cv');
    }

    /**
     * Tính tổng điểm cuối từ chi_tiet_danh_gia.
     */
    public function tinhTongDiemCuoi(int $phieuId): float
    {
        return (float) DB::table('chi_tiet_danh_gia')
            ->where('phieu_id', $phieuId)
            ->sum('diem_cuoi');
    }

    /**
     * Xác định xếp loại theo quy tắc của đợt đánh giá.
     */
    public function xepLoai(PhieuDanhGia $phieu, float $diem): string
    {
        $quyTac = $phieu->dot?->quyTac;

        if (! $quyTac) {
            return match (true) {
                $diem >= 90 => 'Xuất sắc',
                $diem >= 80 => 'Tốt',
                $diem >= 65 => 'Khá',
                $diem >= 50 => 'Trung bình',
                default => 'Yếu',
            };
        }

        return $quyTac->xepLoai($diem);
    }

    /**
     * Ghi nhật ký hệ thống.
     */
    public function log(
        int $userId,
        string $hanhDong,
        string $module,
        ?string $moTa = null,
        ?int $doiTuongId = null,
        string $doiTuong = 'phieu_danh_gia',
    ): void {
        NhatKyHeThong::create([
            'user_id' => $userId,
            'hanh_dong' => $hanhDong,
            'module' => $module,
            'doi_tuong' => $doiTuong,
            'doi_tuong_id' => $doiTuongId,
            'mo_ta' => $moTa,
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * Lấy đợt đánh giá đang mở.
     */
    public function getDotDangMo(): ?DotDanhGia
    {
        return DotDanhGia::where('trang_thai', 'Đang mở')
            ->latest('id')
            ->first();
    }

    /**
     * Kiểm tra sinh viên có thể nộp/sửa phiếu không.
     */
    public function coTheNop(PhieuDanhGia $phieu): bool
    {
        return $phieu->trang_thai === PhieuDanhGia::TRANG_THAI_CHUA_NOP
            || $phieu->trang_thai_quy_trinh === PhieuDanhGia::QUY_TRINH_TRA_VE_CHINH_SUA;
    }
}
