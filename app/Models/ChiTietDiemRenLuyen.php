<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChiTietDiemRenLuyen extends Model
{
    use HasFactory;

    protected $table = 'chi_tiet_diem_ren_luyen';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'phieu_danh_gia_id',
        'tieu_chi_id',
        'nguon_diem',
        'diem_he_thong_goi_y',
        'diem_sinh_vien_nhap',
        'diem_lop_duyet',
        'diem_co_van_duyet',
        'diem_pctsv_duyet',
        'diem_chinh_thuc',
        'ghi_chu_sinh_vien',
        'ghi_chu_lop',
        'ghi_chu_co_van',
        'ghi_chu_pctsv',
        'trang_thai',
    ];


    public function phieuDanhGia(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_danh_gia_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_id');
    }

    public function minhChungs(): HasMany
    {
        return $this->hasMany(MinhChungDiem::class, 'chi_tiet_diem_id');
    }
    
}
