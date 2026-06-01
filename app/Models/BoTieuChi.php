<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BoTieuChi extends Model
{
    use HasFactory;

    protected $table = 'bo_tieu_chi';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nam_hoc_id',
        'ten_bo_tieu_chi',
        'mo_ta',
        'phien_ban',
        'trang_thai',
        'nguoi_tao_id',
    ];


    public function namHoc(): BelongsTo
    {
        return $this->belongsTo(NamHoc::class, 'nam_hoc_id');
    }

    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_tao_id');
    }

    public function tieuChis(): HasMany
    {
        return $this->hasMany(TieuChi::class, 'bo_tieu_chi_id');
    }
    
}
