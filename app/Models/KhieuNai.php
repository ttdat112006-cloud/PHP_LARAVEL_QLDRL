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
        'diem_de_nghi', 'trang_thai', 'nguoi_phu_trach_id',
        'muc_do', 'han_xu_ly', 'ngay_tiep_nhan',
        'ket_qua_xu_ly', 'xu_ly_boi', 'ngay_xu_ly',
    ];

    protected $casts = [
        'han_xu_ly' => 'datetime',
        'ngay_tiep_nhan' => 'datetime',
        'ngay_xu_ly' => 'datetime',
    ];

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

    public function nguoiPhuTrach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nguoi_phu_trach_id');
    }
}
