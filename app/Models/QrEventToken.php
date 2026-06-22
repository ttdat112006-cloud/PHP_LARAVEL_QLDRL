<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QrEventToken extends Model
{
    protected $table = 'ma_qr_su_kien';

    protected $fillable = [
        'su_kien_id',
        'ma_qr',
        'thoi_gian_hieu_luc_tu',
        'thoi_gian_hieu_luc_den',
        'trang_thai',
        'tao_boi',
    ];

    protected $casts = [
        'thoi_gian_hieu_luc_tu' => 'datetime',
        'thoi_gian_hieu_luc_den' => 'datetime',
    ];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'su_kien_id');
    }
}
