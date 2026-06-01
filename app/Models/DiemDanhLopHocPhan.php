<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DiemDanhLopHocPhan extends Model
{
    use HasFactory;

    protected $table = 'diem_danh_lop_hoc_phan';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'sinh_vien_id',
        'lop_hoc_phan_id',
        'ngay_hoc',
        'trang_thai',
        'ghi_chu',
    ];


    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function lopHocPhan(): BelongsTo
    {
        return $this->belongsTo(LopHocPhan::class, 'lop_hoc_phan_id');
    }
    
}
