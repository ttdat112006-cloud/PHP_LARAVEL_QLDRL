<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuKienDoiTuong extends Model
{
    protected $table = 'su_kien_doi_tuong';

    protected $fillable = [
        'sk_id',
        'loai_doi_tuong',
        'khoa_id',
        'nganh_id',
        'lop_id',
        'khoa_hoc_id',
        'clb_id',
        'bo_phan_id',
        'sv_id',
        'bat_buoc',
        'ghi_chu',
    ];

    protected $casts = ['bat_buoc' => 'boolean'];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'sk_id');
    }

    public function boPhan(): BelongsTo
    {
        return $this->belongsTo(BoPhan::class, 'bo_phan_id');
    }

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function lop(): BelongsTo
    {
        return $this->belongsTo(Lop::class, 'lop_id');
    }

    public function khoaHoc(): BelongsTo
    {
        return $this->belongsTo(KhoaHoc::class, 'khoa_hoc_id');
    }

    public function clb(): BelongsTo
    {
        return $this->belongsTo(CauLacBo::class, 'clb_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }

    public function getTenHienThiAttribute(): string
    {
        return match ($this->loai_doi_tuong) {
            'TOAN_TRUONG' => 'Toan truong',
            'BO_PHAN' => 'Bo phan: '.($this->boPhan?->ten_bo_phan ?? 'N/A'),
            'KHOA' => 'Khoa: '.($this->khoa?->ten_khoa ?? 'N/A'),
            'LOP' => 'Lop: '.($this->lop?->ten_lop ?? 'N/A'),
            'KHOA_HOC' => 'Khoa hoc: '.($this->khoaHoc?->ten_kh ?? 'N/A'),
            'CLB' => 'CLB: '.($this->clb?->ten_clb ?? 'N/A'),
            'SINH_VIEN' => 'Sinh vien: '.($this->sinhVien?->ho_ten ?? 'N/A'),
            default => $this->loai_doi_tuong,
        };
    }
}
