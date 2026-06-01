<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TieuChi extends Model
{
    use HasFactory;

    protected $table = 'tieu_chi';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'bo_tieu_chi_id',
        'tieu_chi_cha_id',
        'ma_tieu_chi',
        'ten_tieu_chi',
        'mo_ta',
        'diem_toi_da',
        'diem_toi_thieu',
        'kieu_tinh_diem',
        'nguon_diem',
        'bat_buoc_minh_chung',
        'cho_phep_sinh_vien_tu_khai',
        'cho_phep_vuot_diem_toi_da',
        'thu_tu',
        'cap_do',
        'trang_thai',
    ];


    public function boTieuChi(): BelongsTo
    {
        return $this->belongsTo(BoTieuChi::class, 'bo_tieu_chi_id');
    }

    public function tieuChiCha(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_cha_id');
    }

    public function tieuChiCon(): HasMany
    {
        return $this->hasMany(TieuChi::class, 'tieu_chi_cha_id')->orderBy('thu_tu');
    }

    public function quyTacTinhDiems(): HasMany
    {
        return $this->hasMany(QuyTacTinhDiem::class, 'tieu_chi_id');
    }
    
}
