<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class YeuCauCongDiem extends Model
{
    use HasFactory;

    protected $table = 'yeu_cau_cong_diem';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'sinh_vien_id',
        'ky_danh_gia_id',
        'tieu_chi_id',
        'diem_de_nghi',
        'noi_dung_giai_trinh',
        'trang_thai',
        'nguoi_duyet_hien_tai_id',
        'ngay_gui',
    ];


    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function kyDanhGia(): BelongsTo
    {
        return $this->belongsTo(KyDanhGia::class, 'ky_danh_gia_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tieu_chi_id');
    }

    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_duyet_hien_tai_id');
    }

    /**
     * Get associated evidence files from the join table.
     */
    public function getFilesAttribute()
    {
        return \Illuminate\Support\Facades\DB::table('minh_chung_yeu_cau')
            ->where('yeu_cau_cong_diem_id', $this->id)
            ->get();
    }
}
