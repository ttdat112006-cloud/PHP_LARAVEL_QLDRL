<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LopHocPhan extends Model
{
    use HasFactory;

    protected $table = 'lop_hoc_phan';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ma_lop_hoc_phan',
        'mon_hoc_id',
        'nhan_su_id',
        'nam_hoc_id',
        'hoc_ky',
        'trang_thai',
    ];


    public function monHoc(): BelongsTo
    {
        return $this->belongsTo(MonHoc::class, 'mon_hoc_id');
    }

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(NhanSu::class, 'nhan_su_id');
    }

    public function namHoc(): BelongsTo
    {
        return $this->belongsTo(NamHoc::class, 'nam_hoc_id');
    }

    public function sinhViens(): BelongsToMany
    {
        return $this->belongsToMany(SinhVien::class, 'sinh_vien_lop_hoc_phan', 'lop_hoc_phan_id', 'sinh_vien_id')
                    ->withPivot('diem_gpa', 'trang_thai');
    }

    public function diemDanhs(): HasMany
    {
        return $this->hasMany(DiemDanhLopHocPhan::class, 'lop_hoc_phan_id');
    }

    public function baoCaos(): HasMany
    {
        return $this->hasMany(BaoCaoViPhamLopHocPhan::class, 'lop_hoc_phan_id');
    }
    
}
