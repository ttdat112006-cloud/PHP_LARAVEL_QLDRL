<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SinhVien extends Model
{
    protected $table = 'sinh_vien';

    protected $fillable = [
        'user_id', 'ma_sv', 'ho_ten', 'gioi_tinh',
        'ngay_sinh', 'so_dien_thoai', 'dia_chi',
        'lop_id', 'khoa_id', 'khoa_hoc_id', 'trang_thai',
    ];

    protected $casts = [
        'ngay_sinh' => 'date',
        'trang_thai' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lop(): BelongsTo
    {
        return $this->belongsTo(Lop::class, 'lop_id');
    }

    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function khoaHoc(): BelongsTo
    {
        return $this->belongsTo(KhoaHoc::class, 'khoa_hoc_id');
    }

    public function phieuDanhGias(): HasMany
    {
        return $this->hasMany(PhieuDanhGia::class, 'sv_id');
    }

    public function khieuNais(): HasMany
    {
        return $this->hasMany(KhieuNai::class, 'sv_id');
    }

    public function thanhVienClbs(): HasMany
    {
        return $this->hasMany(ThanhVienClb::class, 'sv_id');
    }
}
