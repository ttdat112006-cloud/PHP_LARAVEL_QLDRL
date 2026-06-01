<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuyTacTinhDiem extends Model
{
    use HasFactory;

    protected $table = 'quy_tac_tinh_diem';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'tieu_chi_id',
        'ten_quy_tac',
        'ma_du_lieu',
        'toan_tu',
        'gia_tri_so_sanh',
        'diem_ket_qua',
        'do_uu_tien',
        'trang_thai',
    ];


    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_id');
    }
    
}
