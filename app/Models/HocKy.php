<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HocKy extends Model
{
    protected $table = 'hoc_ky';

    protected $fillable = [
        'nam_hoc_id',
        'ma_hoc_ky',
        'ten_hoc_ky',
        'thu_tu',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'date',
        'ngay_ket_thuc' => 'date',
        'trang_thai' => 'boolean',
    ];

    public function namHoc(): BelongsTo
    {
        return $this->belongsTo(NamHoc::class, 'nam_hoc_id');
    }

    public function dotDanhGias(): HasMany
    {
        return $this->hasMany(DotDanhGia::class, 'hoc_ky_id');
    }
}
