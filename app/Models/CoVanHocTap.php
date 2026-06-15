<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoVanHocTap extends Model
{
    protected $table = 'co_van_hoc_tap';

    protected $fillable = [
        'user_id', 'ma_cv', 'ho_ten', 'chuc_danh',
        'khoa_id', 'so_dien_thoai', 'trang_thai',
    ];

    protected $casts = ['trang_thai' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function phanCongCoVans(): HasMany
    {
        return $this->hasMany(PhanCongCoVan::class, 'co_van_id');
    }
}
