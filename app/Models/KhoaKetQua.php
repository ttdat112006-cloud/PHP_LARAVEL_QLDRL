<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KhoaKetQua extends Model
{
    protected $table = 'khoa_ket_qua';

    protected $fillable = [
        'dot_id', 'doi_tuong', 'khoa_id', 'lop_id',
        'ghi_chu', 'khoa_boi',
    ];

    public function dot(): BelongsTo
    {
        return $this->belongsTo(DotDanhGia::class, 'dot_id');
    }

    public function khoaBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'khoa_boi');
    }
}
