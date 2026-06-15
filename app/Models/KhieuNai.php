<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KhieuNai extends Model
{
    protected $table = 'khieu_nai';

    protected $fillable = [
        'phieu_id', 'loai_khieu_nai', 'thoi_gian_khieu_nai_id',
        'sv_id', 'tc_id', 'noi_dung',
        'diem_de_nghi', 'trang_thai',
        'ket_qua_xu_ly', 'xu_ly_boi', 'ngay_xu_ly',
    ];

    protected $casts = ['ngay_xu_ly' => 'datetime'];

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sv_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tc_id');
    }

    public function xuLyBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'xu_ly_boi');
    }
}
