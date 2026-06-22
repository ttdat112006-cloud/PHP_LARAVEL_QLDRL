<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuKienDiemCongSinhVien extends Model
{
    protected $table = 'su_kien_diem_cong_sinh_vien';

    protected $fillable = [
        'sk_id',
        'sv_id',
        'tieu_chi_id',
        'phieu_id',
        'diem_de_xuat',
        'diem_duyet',
        'trang_thai',
        'nguoi_de_xuat',
        'nguoi_duyet_cv',
        'nguoi_duyet_ctsv',
        'ghi_chu',
        'ngay_de_xuat',
        'ngay_duyet_cv',
        'ngay_duyet_ctsv',
    ];

    protected $casts = [
        'ngay_de_xuat' => 'datetime',
        'ngay_duyet_cv' => 'datetime',
        'ngay_duyet_ctsv' => 'datetime',
    ];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'sk_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_id');
    }

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }
}
