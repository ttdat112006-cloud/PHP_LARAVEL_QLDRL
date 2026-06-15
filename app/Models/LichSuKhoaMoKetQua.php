<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichSuKhoaMoKetQua extends Model
{
    protected $table = 'lich_su_khoa_mo_ket_qua';

    protected $fillable = [
        'phieu_id',
        'dot_id',
        'lop_id',
        'khoa_id',
        'hanh_dong',
        'thuc_hien_boi',
        'ly_do',
    ];
}
