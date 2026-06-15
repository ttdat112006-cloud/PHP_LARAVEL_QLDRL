<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BaoCaoXuatFile extends Model
{
    protected $table = 'bao_cao_xuat_file';

    protected $fillable = [
        'loai_bao_cao',
        'dinh_dang',
        'dot_id',
        'hoc_ky_id',
        'khoa_id',
        'lop_id',
        'sv_id',
        'ten_file',
        'duong_dan_file',
        'xuat_boi',
    ];

    public function xuatBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'xuat_boi');
    }
}
