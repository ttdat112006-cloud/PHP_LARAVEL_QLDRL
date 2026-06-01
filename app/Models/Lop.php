<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lop extends Model
{
    use HasFactory;

    protected $table = 'lop';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nganh_id',
        'he_dao_tao_id',
        'ma_lop',
        'ten_lop',
        'khoa_hoc',
        'nam_nhap_hoc',
        'trang_thai',
    ];


    public function nganh(): BelongsTo
    {
        return $this->belongsTo(Nganh::class, 'nganh_id');
    }

    public function heDaoTao(): BelongsTo
    {
        return $this->belongsTo(HeDaoTao::class, 'he_dao_tao_id');
    }

    public function sinhViens(): HasMany
    {
        return $this->hasMany(SinhVien::class, 'lop_id');
    }
    
}
