<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoPhan extends Model
{
    protected $table = 'bo_phan';

    protected $fillable = [
        'ma_bo_phan', 'ten_bo_phan', 'loai_bo_phan',
        'khoa_id', 'clb_id', 'bo_phan_cha_id',
        'mo_ta', 'trang_thai',
    ];

    protected $casts = ['trang_thai' => 'boolean'];

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function clb(): BelongsTo
    {
        return $this->belongsTo(CauLacBo::class, 'clb_id');
    }

    public function boPhanCha(): BelongsTo
    {
        return $this->belongsTo(BoPhan::class, 'bo_phan_cha_id');
    }

    public function boPhanCons(): HasMany
    {
        return $this->hasMany(BoPhan::class, 'bo_phan_cha_id');
    }

    public function userBoPhan(): HasMany
    {
        return $this->hasMany(UserBoPhan::class, 'bo_phan_id');
    }
}
