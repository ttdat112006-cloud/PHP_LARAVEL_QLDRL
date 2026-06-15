<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChucVuBoPhan extends Model
{
    protected $table = 'chuc_vu_bo_phan';

    protected $fillable = ['ma_chuc_vu', 'ten_chuc_vu', 'mo_ta'];

    public function userBoPhan(): HasMany
    {
        return $this->hasMany(UserBoPhan::class, 'chuc_vu_id');
    }
}
