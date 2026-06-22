<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietDanhGia extends Model
{
    protected $table = 'chi_tiet_danh_gia';

    protected $fillable = [
        'phieu_id', 'tc_id',
        'diem_sv', 'diem_su_kien', 'diem_cv', 'diem_cuoi', 'ghi_chu',
    ];

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tc_id');
    }
}
