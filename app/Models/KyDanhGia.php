<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KyDanhGia extends Model
{
    use HasFactory;

    protected $table = 'ky_danh_gia';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nam_hoc_id',
        'bo_tieu_chi_id',
        'hoc_ky',
        'ten_ky_danh_gia',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'han_sinh_vien_tu_danh_gia',
        'han_lop_duyet',
        'han_co_van_duyet',
        'han_pctsv_duyet',
        'trang_thai',
        'nguoi_tao_id',
    ];


    public function namHoc(): BelongsTo
    {
        return $this->belongsTo(NamHoc::class, 'nam_hoc_id');
    }

    public function boTieuChi(): BelongsTo
    {
        return $this->belongsTo(BoTieuChi::class, 'bo_tieu_chi_id');
    }

    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_tao_id');
    }
    
}
