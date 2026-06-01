<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HoSoGiangVien extends Model
{
    use HasFactory;

    protected $table = 'ho_so_giang_vien';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'nhan_su_id',
        'hoc_vi',
        'bo_mon',
        'chuyen_nganh',
    ];


    public function nhanSu(): BelongsTo
    {
        return $this->belongsTo(NhanSu::class, 'nhan_su_id');
    }
    
}
