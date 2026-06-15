<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GiaHanThoiGian extends Model
{
    protected $table = 'gia_han_thoi_gian';

    protected $fillable = [
        'dot_id', 'doi_tuong', 'khoa_id', 'lop_id',
        'sv_id', 'ngay_gia_han', 'ly_do', 'created_by',
    ];

    protected $casts = ['ngay_gia_han' => 'date'];

    public function dot(): BelongsTo
    {
        return $this->belongsTo(DotDanhGia::class, 'dot_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
