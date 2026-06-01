<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DangKySuKien extends Model
{
    use HasFactory;

    protected $table = 'dang_ky_su_kien';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'su_kien_id',
        'sinh_vien_id',
        'thoi_gian_dang_ky',
        'trang_thai',
    ];


    public function suKien(): BelongsTo
    {
        return $this->belongsTo(SuKien::class, 'su_kien_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }
    
}
