<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBoPhan extends Model
{
    protected $table = 'user_bo_phan';

    protected $fillable = [
        'user_id', 'bo_phan_id', 'chuc_vu_id',
        'tu_ngay', 'den_ngay', 'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => 'boolean',
        'tu_ngay' => 'date',
        'den_ngay' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function boPhan(): BelongsTo
    {
        return $this->belongsTo(BoPhan::class, 'bo_phan_id');
    }

    public function chucVu(): BelongsTo
    {
        return $this->belongsTo(ChucVuBoPhan::class, 'chuc_vu_id');
    }
}
