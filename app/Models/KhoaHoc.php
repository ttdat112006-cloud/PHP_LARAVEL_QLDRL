<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KhoaHoc extends Model
{
    protected $table = 'khoa_hoc';

    protected $fillable = ['ma_kh', 'ten_kh', 'nam_bat_dau', 'nam_ket_thuc', 'trang_thai'];

    protected $casts = ['trang_thai' => 'boolean'];

    public function lops(): HasMany
    {
        return $this->hasMany(Lop::class, 'khoa_hoc_id');
    }
}
