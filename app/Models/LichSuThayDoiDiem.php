<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichSuThayDoiDiem extends Model
{
    protected $table = 'lich_su_thay_doi_diem';

    protected $fillable = [
        'phieu_id',
        'chi_tiet_id',
        'tieu_chi_id',
        'nguoi_sua_id',
        'vai_tro_sua',
        'diem_truoc',
        'diem_sau',
        'ly_do',
    ];
}
