<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CauHinhXepLoai extends Model
{
    protected $table = 'cau_hinh_xep_loai';

    protected $fillable = [
        'nam_hoc_id',
        'xep_loai',
        'diem_tu',
        'diem_den',
        'ghi_chu',
    ];

    public function namHoc(): BelongsTo
    {
        return $this->belongsTo(NamHoc::class, 'nam_hoc_id');
    }
}
