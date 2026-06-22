<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuKienCauHinhDiem extends Model
{
    protected $table = 'su_kien_cau_hinh_diem';

    protected $fillable = [
        'sk_id',
        'tieu_chi_id',
        'diem_cong',
        'diem_toi_da',
        'dieu_kien_nhan_diem',
        'tu_dong_cong',
        'ghi_chu',
    ];

    protected $casts = ['tu_dong_cong' => 'boolean'];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'sk_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_id');
    }
}
