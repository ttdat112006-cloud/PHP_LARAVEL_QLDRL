<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuKienDonViToChuc extends Model
{
    protected $table = 'su_kien_don_vi_to_chuc';

    protected $fillable = [
        'sk_id',
        'bo_phan_id',
        'clb_id',
        'khoa_id',
        'vai_tro_to_chuc',
        'nguoi_phu_trach',
        'ghi_chu',
    ];

    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'sk_id');
    }

    public function boPhan(): BelongsTo
    {
        return $this->belongsTo(BoPhan::class, 'bo_phan_id');
    }

    public function nguoiPhuTrach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nguoi_phu_trach');
    }
}
