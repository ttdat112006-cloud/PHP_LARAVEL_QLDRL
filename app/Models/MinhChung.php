<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MinhChung extends Model
{
    protected $table = 'minh_chung';

    protected $fillable = [
        'phieu_id', 'tc_id', 'ten_file', 'ten_goc', 'duong_dan', 'url_xem_truoc',
        'loai_file', 'mime_type', 'kich_thuoc', 'mo_ta',
        'trang_thai', 'trang_thai_xu_ly', 'duyet_boi', 'ngay_duyet', 'ghi_chu_duyet',
        'ly_do_tu_choi', 'han_bo_sung', 'so_lan_bo_sung', 'ngay_nop_lai', 'uploaded_by',
    ];

    protected $casts = [
        'ngay_duyet' => 'datetime',
        'han_bo_sung' => 'datetime',
        'ngay_nop_lai' => 'datetime',
    ];

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }

    public function tieuChi(): BelongsTo
    {
        return $this->belongsTo(TieuChi::class, 'tc_id');
    }

    public function duyetBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'duyet_boi');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
