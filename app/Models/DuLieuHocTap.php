<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DuLieuHocTap extends Model
{
    use HasFactory;

    protected $table = 'du_lieu_hoc_tap';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'sinh_vien_id',
        'ky_danh_gia_id',
        'diem_trung_binh',
        'xep_loai_hoc_tap',
        'diem_trung_binh_hoc_ky_truoc',
        'so_buoi_vang',
        'co_vi_pham_quy_che_thi',
        'co_vi_pham_phap_luat',
        'da_dong_hoc_phi',
        'da_dong_bao_hiem',
        'da_hoan_thanh_sinh_hoat_cong_dan',
        'muc_do_sinh_hoat_cong_dan',
        'da_khao_sat_giang_day',
        'nguon_du_lieu',
        'thoi_gian_dong_bo',
    ];


    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function kyDanhGia(): BelongsTo
    {
        return $this->belongsTo(KyDanhGia::class, 'ky_danh_gia_id');
    }
    
}
