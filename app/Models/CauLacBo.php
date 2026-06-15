<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CauLacBo extends Model
{
    protected $table = 'cau_lac_bo';

    protected $fillable = [
        'ma_clb', 'ten_clb', 'mo_ta', 'logo',
        'ngay_thanh_lap', 'khoa_id', 'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => 'boolean',
        'ngay_thanh_lap' => 'date',
    ];

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function thanhViens(): HasMany
    {
        return $this->hasMany(ThanhVienClb::class, 'clb_id');
    }

    public function suKiens(): HasMany
    {
        return $this->hasMany(SuKien::class, 'clb_id');
    }

    public function chiDinhChuNhiems(): HasMany
    {
        return $this->hasMany(ChiDinhChuNhiem::class, 'clb_id');
    }
}
