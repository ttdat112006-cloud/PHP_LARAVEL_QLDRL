<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportSinhVienChiTiet extends Model
{
    protected $table = 'import_sinh_vien_chi_tiet';

    protected $fillable = [
        'import_id',
        'ma_sv',
        'ho_ten',
        'email',
        'so_dien_thoai',
        'gioi_tinh',
        'ngay_sinh',
        'ma_lop',
        'ten_lop',
        'ma_khoa',
        'ten_khoa',
        'trang_thai',
        'loi',
        'user_id',
        'sinh_vien_id',
    ];

    protected $casts = [
        'ngay_sinh' => 'date',
    ];

    public function import(): BelongsTo
    {
        return $this->belongsTo(ImportSinhVien::class, 'import_id');
    }
}
