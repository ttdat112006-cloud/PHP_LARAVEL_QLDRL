<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MinhChungDiem extends Model
{
    use HasFactory;

    protected $table = 'minh_chung_diem';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'chi_tiet_diem_id',
        'ten_tep',
        'duong_dan_tep',
        'loai_tep',
        'kich_thuoc',
        'mo_ta',
        'nguoi_tai_len_id',
        'ngay_tai_len',
    ];


    public function chiTiet(): BelongsTo
    {
        return $this->belongsTo(ChiTietDiemRenLuyen::class, 'chi_tiet_diem_id');
    }

    public function nguoiTaiLen(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_tai_len_id');
    }
    
}
