<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThoiGianKhieuNai extends Model
{
    protected $table = 'thoi_gian_khieu_nai';

    protected $fillable = [
        'dot_id',
        'hoc_ky_id',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
        'ghi_chu',
        'tao_boi',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'datetime',
        'ngay_ket_thuc' => 'datetime',
    ];

    public function dot(): BelongsTo
    {
        return $this->belongsTo(DotDanhGia::class, 'dot_id');
    }
}
