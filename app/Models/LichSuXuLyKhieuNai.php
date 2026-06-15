<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichSuXuLyKhieuNai extends Model
{
    protected $table = 'lich_su_xu_ly_khieu_nai';

    protected $fillable = [
        'khieu_nai_id',
        'nguoi_xu_ly_id',
        'trang_thai_truoc',
        'trang_thai_sau',
        'noi_dung_xu_ly',
        'diem_truoc',
        'diem_sau',
    ];
}
