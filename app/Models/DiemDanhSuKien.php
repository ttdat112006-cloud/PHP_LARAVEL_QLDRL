<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DiemDanhSuKien extends Model
{
    use HasFactory;

    protected $table = 'diem_danh_su_kien';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'su_kien_id',
        'sinh_vien_id',
        'ma_qr_su_kien_id',
        'thoi_gian_diem_danh',
        'dia_chi_ip',
        'vi_tri_lat',
        'vi_tri_lng',
        'trang_thai_duyet',
        'loai_tham_gia',
        'diem_thuong',
        'nguoi_duyet_id',
        'thoi_gian_duyet',
        'ghi_chu_duyet',
    ];


    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'su_kien_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function maQrSuKien(): BelongsTo
    {
        return $this->belongsTo(MaQrSuKien::class, 'ma_qr_su_kien_id');
    }
    
}
