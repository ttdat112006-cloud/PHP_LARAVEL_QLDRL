<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhanCongCoVan extends Model
{
    protected $table = 'phan_cong_co_van';

    protected $fillable = ['co_van_id', 'lop_id', 'hoc_ky', 'trang_thai'];

    protected $casts = ['trang_thai' => 'boolean'];

    public function coVan(): BelongsTo
    {
        return $this->belongsTo(CoVanHocTap::class, 'co_van_id');
    }

    public function lop(): BelongsTo
    {
        return $this->belongsTo(Lop::class, 'lop_id');
    }
}
