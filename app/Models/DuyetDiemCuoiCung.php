<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DuyetDiemCuoiCung extends Model
{
    protected $table = 'duyet_diem_cuoi_cung';

    protected $fillable = [
        'phieu_id',
        'diem_truoc', 'diem_sau',
        'xep_loai_truoc', 'xep_loai_sau',
        'ly_do', 'duyet_boi',
    ];

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }

    public function duyetBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'duyet_boi');
    }
}
