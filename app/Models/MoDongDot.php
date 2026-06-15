<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoDongDot extends Model
{
    protected $table = 'mo_dong_dot';

    protected $fillable = [
        'dot_id', 'doi_tuong', 'khoa_id', 'lop_id',
        'hanh_dong', 'ghi_chu', 'thuc_hien_boi',
    ];

    public function dot(): BelongsTo
    {
        return $this->belongsTo(DotDanhGia::class, 'dot_id');
    }

    public function thucHienBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'thuc_hien_boi');
    }
}
