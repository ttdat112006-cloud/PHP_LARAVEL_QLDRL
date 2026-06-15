<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThanhVienClb extends Model
{
    protected $table = 'thanh_vien_clb';

    protected $fillable = [
        'clb_id', 'sv_id', 'vai_tro',
        'ngay_tham_gia', 'ngay_roi', 'trang_thai', 'ghi_chu',
    ];

    protected $casts = [
        'trang_thai' => 'boolean',
        'ngay_tham_gia' => 'date',
        'ngay_roi' => 'date',
    ];

    public function clb(): BelongsTo
    {
        return $this->belongsTo(CauLacBo::class, 'clb_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }
}
