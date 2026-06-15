<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lop extends Model
{
    protected $table = 'lop';

    protected $fillable = ['ma_lop', 'ten_lop', 'khoa_id', 'khoa_hoc_id', 'trang_thai'];

    protected $casts = ['trang_thai' => 'boolean'];

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function khoaHoc(): BelongsTo
    {
        return $this->belongsTo(KhoaHoc::class, 'khoa_hoc_id');
    }

    public function sinhViens(): HasMany
    {
        return $this->hasMany(SinhVien::class, 'lop_id');
    }

    public function phanCongCoVans(): HasMany
    {
        return $this->hasMany(PhanCongCoVan::class, 'lop_id');
    }
}
