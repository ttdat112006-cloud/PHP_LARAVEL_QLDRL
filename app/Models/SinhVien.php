<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SinhVien extends Model
{
    use HasFactory;

    protected $table = 'sinh_vien';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nguoi_dung_id',
        'lop_id',
        'ma_sinh_vien',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'so_dien_thoai',
        'dia_chi',
        'trang_thai_hoc_tap',
    ];


    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_dung_id');
    }

    public function lop(): BelongsTo
    {
        return $this->belongsTo(Lop::class, 'lop_id');
    }

    public function phieuDanhGias(): HasMany
    {
        return $this->hasMany(PhieuDanhGia::class, 'sinh_vien_id');
    }

    public function diemDanhSuKiens(): HasMany
    {
        return $this->hasMany(DiemDanhSuKien::class, 'sinh_vien_id');
    }

    public function sinhVienLopHocPhans(): HasMany
    {
        return $this->hasMany(SinhVienLopHocPhan::class, 'sinh_vien_id');
    }
    
}
