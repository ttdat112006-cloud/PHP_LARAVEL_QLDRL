<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CanBoCtsv extends Model
{
    protected $table = 'can_bo_ctsv';

    protected $fillable = [
        'user_id', 'ma_cb', 'ho_ten', 'chuc_vu',
        'so_dien_thoai', 'trang_thai',
    ];

    protected $casts = ['trang_thai' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
