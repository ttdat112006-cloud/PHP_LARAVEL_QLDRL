<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImportSinhVien extends Model
{
    protected $table = 'import_sinh_vien';

    protected $fillable = [
        'ten_file',
        'duong_dan_file',
        'tong_dong',
        'so_dong_thanh_cong',
        'so_dong_loi',
        'trang_thai',
        'import_boi',
    ];

    public function importBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'import_boi');
    }

    public function chiTiets(): HasMany
    {
        return $this->hasMany(ImportSinhVienChiTiet::class, 'import_id');
    }
}
