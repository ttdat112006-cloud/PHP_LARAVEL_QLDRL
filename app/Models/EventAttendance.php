<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventAttendance extends Model
{
    protected $table = 'diem_danh_su_kien';

    protected $fillable = [
        'su_kien_id',
        'sinh_vien_id',
        'ma_qr_su_kien_id',
        'thoi_gian_quet',
        'han_xac_nhan',
        'thoi_gian_xac_nhan',
        'anh_xac_nhan',
        'dia_chi_ip',
        'vi_tri_lat',
        'vi_tri_lng',
        'trang_thai_duyet',
        'nguoi_duyet_id',
        'thoi_gian_duyet',
        'ghi_chu_duyet',
    ];

    protected $casts = [
        'thoi_gian_quet' => 'datetime',
        'han_xac_nhan' => 'datetime',
        'thoi_gian_xac_nhan' => 'datetime',
        'thoi_gian_duyet' => 'datetime',
    ];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'su_kien_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function qrToken(): BelongsTo
    {
        return $this->belongsTo(QrEventToken::class, 'ma_qr_su_kien_id');
    }
}
