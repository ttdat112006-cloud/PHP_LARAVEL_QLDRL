<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NhanSu extends Model
{
    use HasFactory;

    protected $table = 'nhan_su';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nguoi_dung_id',
        'don_vi_id',
        'ma_nhan_su',
        'ho_ten',
        'so_dien_thoai',
        'chuc_vu',
        'loai_nhan_su',
        'trang_thai',
    ];


    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_dung_id');
    }

    public function donVi(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'don_vi_id');
    }

    public function hoSoGiangVien(): HasOne
    {
        return $this->hasOne(HoSoGiangVien::class, 'nhan_su_id');
    }
    
}
