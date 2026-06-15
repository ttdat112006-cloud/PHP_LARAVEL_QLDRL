<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Khoa extends Model
{
    protected $table = 'khoa';

    protected $fillable = ['ma_khoa', 'ten_khoa', 'mo_ta', 'trang_thai'];

    protected $casts = ['trang_thai' => 'boolean'];

    public function lops(): HasMany
    {
        return $this->hasMany(Lop::class, 'khoa_id');
    }

    public function coVans(): HasMany
    {
        return $this->hasMany(CoVanHocTap::class, 'khoa_id');
    }

    public function sinhViens(): HasMany
    {
        return $this->hasMany(SinhVien::class, 'khoa_id');
    }
}
