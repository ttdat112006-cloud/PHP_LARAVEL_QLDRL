<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuXuLySuKien extends Model
{
    protected $table = 'lich_su_xu_ly_su_kien';

    protected $fillable = [
        'sk_id',
        'hanh_dong',
        'trang_thai_truoc',
        'trang_thai_sau',
        'ghi_chu',
        'thuc_hien_boi',
    ];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'sk_id');
    }

    public function thucHienBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'thuc_hien_boi');
    }
}
