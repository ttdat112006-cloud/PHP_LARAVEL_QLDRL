<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThamGiaSuKien extends Model
{
    protected $table = 'tham_gia_su_kien';

    protected $fillable = ['sk_id', 'sv_id', 'xac_nhan', 'ghi_chu'];

    protected $casts = ['xac_nhan' => 'boolean'];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'sk_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }
}
