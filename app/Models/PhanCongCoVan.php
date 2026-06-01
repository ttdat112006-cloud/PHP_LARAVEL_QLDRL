<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PhanCongCoVan extends Model
{
    use HasFactory;

    protected $table = 'phan_cong_co_van';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nhan_su_id',
        'lop_id',
        'nam_hoc_id',
        'hoc_ky',
        'trang_thai',
    ];


    public function nhanSu(): BelongsTo
    {
        return $this->belongsTo(NhanSu::class, 'nhan_su_id');
    }

    public function lop(): BelongsTo
    {
        return $this->belongsTo(Lop::class, 'lop_id');
    }

    public function namHoc(): BelongsTo
    {
        return $this->belongsTo(NamHoc::class, 'nam_hoc_id');
    }
    
}
