<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiemToiDa extends Model
{
    protected $table = 'diem_toi_da';

    protected $fillable = [
        'tc_id', 'diem_max', 'hoc_ky',
        'ap_dung_tu', 'ghi_chu', 'created_by',
    ];

    protected $casts = ['ap_dung_tu' => 'date'];

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tc_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
