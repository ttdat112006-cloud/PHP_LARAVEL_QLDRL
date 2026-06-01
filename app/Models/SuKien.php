<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SuKien extends Model
{
    use HasFactory;

    protected $table = 'su_kien';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ky_danh_gia_id',
        'don_vi_to_chuc_id',
        'tieu_chi_id',
        'ten_su_kien',
        'mo_ta',
        'loai_su_kien',
        'cap_su_kien',
        'diem_du_kien',
        'thoi_gian_bat_dau',
        'thoi_gian_ket_thuc',
        'dia_diem',
        'yeu_cau_dang_ky_truoc',
        'trang_thai',
        'trang_thai_duyet',
        'nguoi_duyet_id',
        'ly_do_tu_choi',
        'doi_tuong_loc',
        'nguoi_tao_id',
    ];


    protected $casts = [
        'doi_tuong_loc' => 'array',
        'thoi_gian_bat_dau' => 'datetime',
        'thoi_gian_ket_thuc' => 'datetime'
    ];

    public function kyDanhGia(): BelongsTo
    {
        return $this->belongsTo(KyDanhGia::class, 'ky_danh_gia_id');
    }

    public function donViToChuc(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'don_vi_to_chuc_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_id');
    }

    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_tao_id');
    }

    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_duyet_id');
    }

    public function dangKys(): HasMany
    {
        return $this->hasMany(DangKySuKien::class, 'su_kien_id');
    }

    public function diemDanhs(): HasMany
    {
        return $this->hasMany(DiemDanhSuKien::class, 'su_kien_id');
    }
    
}
