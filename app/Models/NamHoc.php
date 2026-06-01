<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NamHoc extends Model
{
    use HasFactory;

    protected $table = 'nam_hoc';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ten_nam_hoc',
        'nam_bat_dau',
        'nam_ket_thuc',
        'trang_thai',
    ];


    public function boTieuChis(): HasMany
    {
        return $this->hasMany(BoTieuChi::class, 'nam_hoc_id');
    }

    public function kyDanhGias(): HasMany
    {
        return $this->hasMany(KyDanhGia::class, 'nam_hoc_id');
    }
    
}
