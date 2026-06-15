<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TieuChi extends Model
{
    protected $table = 'tieu_chi';

    protected $fillable = [
        'bo_tc_id', 'ma_tc', 'ten_tc', 'mo_ta',
        'loai', 'thu_tu', 'trang_thai',
    ];

    protected $casts = ['trang_thai' => 'boolean'];

    public function boTieuChi(): BelongsTo
    {
        return $this->belongsTo(BoTieuChi::class, 'bo_tc_id');
    }

    public function diemToiDas(): HasMany
    {
        return $this->hasMany(DiemToiDa::class, 'tc_id');
    }

    public function chiTietDanhGias(): HasMany
    {
        return $this->hasMany(ChiTietDanhGia::class, 'tc_id');
    }
}
