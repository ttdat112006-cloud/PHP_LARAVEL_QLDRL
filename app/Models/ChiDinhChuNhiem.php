<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiDinhChuNhiem extends Model
{
    protected $table = 'chi_dinh_chu_nhiem';

    protected $fillable = [
        'clb_id', 'sv_id', 'tu_ngay', 'den_ngay',
        'so_quyet_dinh', 'ghi_chu', 'created_by',
    ];

    protected $casts = [
        'tu_ngay' => 'date',
        'den_ngay' => 'date',
    ];

    public function clb(): BelongsTo
    {
        return $this->belongsTo(CauLacBo::class, 'clb_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
