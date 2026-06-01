<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PhieuDanhGia extends Model
{
    use HasFactory;

    protected $table = 'phieu_danh_gia';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'sinh_vien_id',
        'ky_danh_gia_id',
        'tong_diem_he_thong',
        'tong_diem_sinh_vien',
        'tong_diem_lop',
        'tong_diem_co_van',
        'tong_diem_pctsv',
        'tong_diem_chinh_thuc',
        'xep_loai',
        'trang_thai',
        'ngay_bat_dau_lam',
        'ngay_nop',
        'ngay_khoa',
    ];


    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function kyDanhGia(): BelongsTo
    {
        return $this->belongsTo(KyDanhGia::class, 'ky_danh_gia_id');
    }

    public function chiTiets(): HasMany
    {
        return $this->hasMany(ChiTietDiemRenLuyen::class, 'phieu_danh_gia_id');
    }
    
}
