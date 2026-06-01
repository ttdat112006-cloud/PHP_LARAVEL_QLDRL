<?php

namespace App\Services;

use App\Models\SinhVien;
use App\Models\KyDanhGia;
use App\Models\PhieuDanhGia;
use App\Models\ChiTietDiemRenLuyen;
use Illuminate\Support\Facades\DB;

class ScoreIntegrationService
{
    /**
     * Calculate and sync automatic scores from academic course sections and student status database.
     */
    public function calculateSystemScores(int $sinhVienId, int $kyDanhGiaId): PhieuDanhGia
    {
        $sinhVien = SinhVien::findOrFail($sinhVienId);
        $kyDanhGia = KyDanhGia::findOrFail($kyDanhGiaId);

        // 1. Get or create PhieuDanhGia for this student and evaluation period
        $phieu = PhieuDanhGia::firstOrCreate(
            [
                'sinh_vien_id' => $sinhVien->id,
                'ky_danh_gia_id' => $kyDanhGia->id,
            ],
            [
                'tong_diem_he_thong' => 0,
                'tong_diem_sinh_vien' => 0,
                'tong_diem_lop' => 0,
                'tong_diem_co_van' => 0,
                'tong_diem_pctsv' => 0,
                'tong_diem_chinh_thuc' => 0,
                'trang_thai' => 'chua_lam',
            ]
        );

        // 2. Fetch academic data for this student in the school year / term
        $namHocId = $kyDanhGia->nam_hoc_id;
        $hocKy = $kyDanhGia->hoc_ky;

        // Get student course sections (Lop học phần) in this term
        $lopHocPhans = DB::table('sinh_vien_lop_hoc_phan')
            ->join('lop_hoc_phan', 'sinh_vien_lop_hoc_phan.lop_hoc_phan_id', '=', 'lop_hoc_phan.id')
            ->where('sinh_vien_lop_hoc_phan.sinh_vien_id', $sinhVien->id)
            ->where('lop_hoc_phan.nam_hoc_id', $namHocId)
            ->where('lop_hoc_phan.hoc_ky', $hocKy)
            ->select('sinh_vien_lop_hoc_phan.*', 'lop_hoc_phan.id as lhp_id')
            ->get();

        // 2.1 Calculate GPA score (I.2)
        $gpaList = $lopHocPhans->pluck('diem_gpa')->filter()->toArray();
        $avgGpa = count($gpaList) > 0 ? array_sum($gpaList) / count($gpaList) : 0;
        
        $gpaPoints = 0.00;
        if ($avgGpa >= 3.6) {
            $gpaPoints = 5.00;
        } elseif ($avgGpa >= 3.2) {
            $gpaPoints = 4.00;
        } elseif ($avgGpa >= 2.5) {
            $gpaPoints = 3.00;
        }

        // Check if GPA is higher than previous term (if exists, add 2 points, capped at 5)
        $previousKy = DB::table('ky_danh_gia')
            ->where('nam_hoc_id', $namHocId)
            ->where('id', '<', $kyDanhGia->id) // Simple previous key indicator
            ->orderBy('id', 'desc')
            ->first();

        if ($previousKy) {
            $prevGpaList = DB::table('sinh_vien_lop_hoc_phan')
                ->join('lop_hoc_phan', 'sinh_vien_lop_hoc_phan.lop_hoc_phan_id', '=', 'lop_hoc_phan.id')
                ->where('sinh_vien_lop_hoc_phan.sinh_vien_id', $sinhVien->id)
                ->where('lop_hoc_phan.nam_hoc_id', $previousKy->nam_hoc_id)
                ->where('lop_hoc_phan.hoc_ky', $previousKy->hoc_ky)
                ->pluck('sinh_vien_lop_hoc_phan.diem_gpa')
                ->filter()
                ->toArray();
            $prevAvgGpa = count($prevGpaList) > 0 ? array_sum($prevGpaList) / count($prevGpaList) : 0;
            if ($avgGpa > $prevAvgGpa && $avgGpa > 0 && $prevAvgGpa > 0) {
                $gpaPoints = min(5.00, $gpaPoints + 2.00);
            }
        }

        // 2.2 Calculate Attendance score (I.3)
        // Count total absences in all courses
        $absencesCount = 0;
        if ($lopHocPhans->count() > 0) {
            $absencesCount = DB::table('diem_danh_lop_hoc_phan')
                ->where('sinh_vien_id', $sinhVien->id)
                ->whereIn('lop_hoc_phan_id', $lopHocPhans->pluck('lhp_id'))
                ->whereIn('trang_thai', ['vang_co_phep', 'vang_khong_phep'])
                ->count();
        }
        
        $attendancePoints = 5.00;
        if ($absencesCount == 1) {
            $attendancePoints = 4.00;
        } elseif ($absencesCount == 2) {
            $attendancePoints = 3.00;
        } elseif ($absencesCount == 3) {
            $attendancePoints = 2.00;
        } elseif ($absencesCount == 4) {
            $attendancePoints = 1.00;
        } elseif ($absencesCount >= 5) {
            $attendancePoints = 0.00;
        }

        // 2.3 Calculate Exam Rules score (I.4)
        // Count violation reports in all courses
        $violationsCount = 0;
        if ($lopHocPhans->count() > 0) {
            $violationsCount = DB::table('bao_cao_vi_pham_lop_hoc_phan')
                ->where('sinh_vien_id', $sinhVien->id)
                ->whereIn('lop_hoc_phan_id', $lopHocPhans->pluck('lhp_id'))
                ->count();
        }
        $examRulesPoints = $violationsCount > 0 ? 0.00 : 5.00;

        // 3. Sync from general student stats (DuLieuHocTap table)
        $duLieuHocTap = DB::table('du_lieu_hoc_tap')
            ->where('sinh_vien_id', $sinhVien->id)
            ->where('ky_danh_gia_id', $kyDanhGia->id)
            ->first();

        $tuitionPoints = 0.00;
        $insurancePoints = 0.00;
        $citizenClassPoints = 0.00;
        $facultySurveyPoints = 0.00;
        $lawPoints = 5.00;
        $trafficPoints = 0.00;
        $citizenWeekPoints = 0.00;

        if ($duLieuHocTap) {
            $tuitionPoints = $duLieuHocTap->da_dong_hoc_phi ? 5.00 : 0.00;
            $insurancePoints = $duLieuHocTap->da_dong_bao_hiem ? 5.00 : 0.00;
            
            if ($duLieuHocTap->da_hoan_thanh_sinh_hoat_cong_dan) {
                $citizenClassPoints = ($duLieuHocTap->muc_do_sinh_hoat_cong_dan == 'tot') ? 5.00 : 2.00;
                $citizenWeekPoints = ($duLieuHocTap->muc_do_sinh_hoat_cong_dan == 'tot') ? 5.00 : 2.00;
            }
            
            $facultySurveyPoints = $duLieuHocTap->da_khao_sat_giang_day ? 5.00 : 0.00;
            $lawPoints = $duLieuHocTap->co_vi_pham_phap_luat ? 0.00 : 5.00;
            $trafficPoints = $duLieuHocTap->co_vi_pham_phap_luat ? -5.00 : 0.00; // Sample traffic report mapping
        }

        // 4. Update or insert details for each auto criteria
        $autoScores = [
            'I.2' => $gpaPoints,
            'I.3' => $attendancePoints,
            'I.4' => $examRulesPoints,
            'II.2' => $tuitionPoints,
            'II.3' => $insurancePoints,
            'II.4' => $citizenClassPoints,
            'II.5' => $facultySurveyPoints,
            'II.6' => $lawPoints,
            'IV.2' => $citizenWeekPoints,
            'IV.7' => $trafficPoints,
        ];

        foreach ($autoScores as $maTieuChi => $diemGoiY) {
            $tieuChiId = DB::table('tieu_chi')->where('ma_tieu_chi', $maTieuChi)->value('id');
            if ($tieuChiId) {
                DB::table('chi_tiet_diem_ren_luyen')->updateOrInsert(
                    [
                        'phieu_danh_gia_id' => $phieu->id,
                        'tieu_chi_id' => $tieuChiId,
                    ],
                    [
                        'nguon_diem' => 'he_thong',
                        'diem_he_thong_goi_y' => $diemGoiY,
                        // If it's a draft or has not been edited, we can set official / student scores to the system default
                        'diem_he_thong_goi_y' => $diemGoiY,
                    ]
                );
            }
        }

        // Calculate and update the total system score on the sheet
        $totalSystemScore = DB::table('chi_tiet_diem_ren_luyen')
            ->where('phieu_danh_gia_id', $phieu->id)
            ->sum('diem_he_thong_goi_y');

        $phieu->update([
            'tong_diem_he_thong' => min(100.00, $totalSystemScore),
        ]);

        return $phieu;
    }
}
