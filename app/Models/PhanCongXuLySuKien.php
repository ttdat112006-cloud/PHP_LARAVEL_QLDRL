<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhanCongXuLySuKien extends Model
{
    protected $table = 'phan_cong_xu_ly_su_kien';

    protected $fillable = [
        'sk_id',
        'user_id',
        'bo_phan_id',
        'nhiem_vu',
        'tu_ngay',
        'den_ngay',
        'trang_thai',
    ];

    protected $casts = [
        'tu_ngay' => 'datetime',
        'den_ngay' => 'datetime',
        'trang_thai' => 'boolean',
    ];
}
