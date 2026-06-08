<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NguoiDung extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'nguoi_dung';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'email',
        'mat_khau_hash',
        'da_xac_thuc_email',
        'trang_thai',
        'lan_dang_nhap_cuoi',
        'ngay_tao',
        'ngay_cap_nhat',
    ];

    public const CREATED_AT = 'ngay_tao';
    public const UPDATED_AT = 'ngay_cap_nhat';


    public function getAuthPasswordName(): string
    {
        return 'mat_khau_hash';
    }

    public function sinhVien(): HasOne
    {
        return $this->hasOne(SinhVien::class, 'nguoi_dung_id');
    }

    public function nhanSu(): HasOne
    {
        return $this->hasOne(NhanSu::class, 'nguoi_dung_id');
    }

    public function vaiTros(): BelongsToMany
    {
        return $this->belongsToMany(VaiTro::class, 'nguoi_dung_vai_tro', 'nguoi_dung_id', 'vai_tro_id')
                    ->withPivot('loai_pham_vi', 'pham_vi_id', 'ngay_bat_dau', 'ngay_ket_thuc', 'trang_thai');
    }
    
}
