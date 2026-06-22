<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuKien extends Model
{
    protected $table = 'su_kien';

    protected $fillable = [
        'ma_sk', 'ten_sk', 'mo_ta', 'ngay_to_chuc',
        'dia_diem', 'so_luong_tham_gia',
        'clb_id', 'khoa_id', 'trang_thai', 'created_by',
    ];

    protected $casts = [
        'ngay_to_chuc' => 'datetime',
        'mo_dang_ky_luc' => 'datetime',
        'dong_dang_ky_luc' => 'datetime',
        'bat_dau_luc' => 'datetime',
        'ket_thuc_luc' => 'datetime',
        'ngay_duyet' => 'datetime',
    ];

    public function clb(): BelongsTo
    {
        return $this->belongsTo(CauLacBo::class, 'clb_id');
    }

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function thamGias(): HasMany
    {
        return $this->hasMany(ThamGiaSuKien::class, 'sk_id');
    }

    public function doiTuongs(): HasMany
    {
        return $this->hasMany(SuKienDoiTuong::class, 'sk_id');
    }

    public function donViToChucs(): HasMany
    {
        return $this->hasMany(SuKienDonViToChuc::class, 'sk_id');
    }

    public function phanCongs(): HasMany
    {
        return $this->hasMany(PhanCongXuLySuKien::class, 'sk_id');
    }
}
