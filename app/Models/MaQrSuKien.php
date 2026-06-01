<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MaQrSuKien extends Model
{
    use HasFactory;

    protected $table = 'ma_qr_su_kien';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'su_kien_id',
        'ma_qr',
        'thoi_gian_hieu_luc_tu',
        'thoi_gian_hieu_luc_den',
        'trang_thai',
        'ngay_tao',
    ];


    protected $casts = [
        'thoi_gian_hieu_luc_tu' => 'datetime',
        'thoi_gian_hieu_luc_den' => 'datetime'
    ];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'su_kien_id');
    }
    
}
