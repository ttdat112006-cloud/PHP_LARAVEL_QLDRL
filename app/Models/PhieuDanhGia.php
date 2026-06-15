<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhieuDanhGia extends Model
{
    protected $table = 'phieu_danh_gia';

    protected $fillable = [
        'dot_id', 'sv_id',
        'tong_diem_sv', 'tong_diem_cv', 'tong_diem_cuoi',
        'xep_loai', 'trang_thai',
        'trang_thai_quy_trinh', 'da_khoa',
        'ban_can_su_id', 'co_van_duyet_id', 'ctsv_chot_id',
        'ngay_bcs_xac_nhan', 'ngay_co_van_duyet', 'ngay_ctsv_chot',
        'khoa_luc', 'khoa_boi', 'mo_khoa_luc', 'mo_khoa_boi',
        'ly_do_mo_khoa', 'xep_loai_tu_dong',
        'ngay_nop', 'ngay_cv_duyet', 'ngay_ctsv_duyet',
        'cv_duyet_boi', 'ctsv_duyet_boi',
        'ghi_chu_sv', 'ghi_chu_cv', 'ghi_chu_ctsv',
    ];

    protected $casts = [
        'ngay_nop' => 'datetime',
        'ngay_cv_duyet' => 'datetime',
        'ngay_ctsv_duyet' => 'datetime',
        'ngay_bcs_xac_nhan' => 'datetime',
        'ngay_co_van_duyet' => 'datetime',
        'ngay_ctsv_chot' => 'datetime',
        'khoa_luc' => 'datetime',
        'mo_khoa_luc' => 'datetime',
        'da_khoa' => 'boolean',
    ];

    // Các trạng thái
    const TRANG_THAI_CHUA_NOP = 'Chưa nộp';

    const TRANG_THAI_DA_NOP = 'Đã nộp';

    const TRANG_THAI_CV_DUYET = 'CV đã duyệt';

    const TRANG_THAI_CTSV_DUYET = 'CTSV đã duyệt';

    const TRANG_THAI_DA_KHOA = 'Đã khóa';

    public function dot(): BelongsTo
    {
        return $this->belongsTo(DotDanhGia::class, 'dot_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }

    public function cvDuyetBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cv_duyet_boi');
    }

    public function ctsvDuyetBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ctsv_duyet_boi');
    }

    public function chiTiets(): HasMany
    {
        return $this->hasMany(ChiTietDanhGia::class, 'phieu_id');
    }

    public function minhChungs(): HasMany
    {
        return $this->hasMany(MinhChung::class, 'phieu_id');
    }

    public function khieuNais(): HasMany
    {
        return $this->hasMany(KhieuNai::class, 'phieu_id');
    }

    public function duyetDiems(): HasMany
    {
        return $this->hasMany(DuyetDiemCuoiCung::class, 'phieu_id');
    }

    public function lichSuDuyets(): HasMany
    {
        return $this->hasMany(LichSuDuyetPhieu::class, 'phieu_id');
    }
}
