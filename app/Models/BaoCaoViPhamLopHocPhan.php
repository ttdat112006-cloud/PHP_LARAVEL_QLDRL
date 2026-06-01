<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BaoCaoViPhamLopHocPhan extends Model
{
    use HasFactory;

    protected $table = 'bao_cao_vi_pham_lop_hoc_phan';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'sinh_vien_id',
        'lop_hoc_phan_id',
        'ngay_vi_pham',
        'noi_dung_vi_pham',
        'muc_do',
        'nguoi_bao_cao_id',
    ];


    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function lopHocPhan(): BelongsTo
    {
        return $this->belongsTo(LopHocPhan::class, 'lop_hoc_phan_id');
    }

    public function nguoiBaoCao(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_bao_cao_id');
    }
    
}
