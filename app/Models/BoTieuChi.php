<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoTieuChi extends Model
{
    protected $table = 'bo_tieu_chi';

    protected $fillable = ['ma_btc', 'ten_btc', 'mo_ta', 'thu_tu', 'trang_thai'];

    protected $casts = ['trang_thai' => 'boolean'];

    public function tieuChis(): HasMany
    {
        return $this->hasMany(TieuChi::class, 'bo_tc_id')->orderBy('thu_tu');
    }
}
