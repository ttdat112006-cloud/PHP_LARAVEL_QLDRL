<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuDuyetPhieu extends Model
{
    protected $table = 'lich_su_duyet_phieu';

    protected $fillable = [
        'phieu_id',
        'nguoi_duyet_id',
        'cap_duyet',
        'hanh_dong',
        'ghi_chu',
    ];

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }

    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nguoi_duyet_id');
    }
}
