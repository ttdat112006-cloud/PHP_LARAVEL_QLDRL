<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DotDanhGia extends Model
{
    protected $table = 'dot_danh_gia';

    protected $fillable = [
        'ma_dot', 'ten_dot', 'hoc_ky_id', 'hoc_ky', 'nam_hoc',
        'quy_tac_id', 'ngay_bat_dau', 'ngay_ket_thuc',
        'trang_thai', 'mo_ta', 'created_by',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'date',
        'ngay_ket_thuc' => 'date',
    ];

    public function quyTac(): BelongsTo
    {
        return $this->belongsTo(QuyTacTinhDiem::class, 'quy_tac_id');
    }

    public function hocKy(): BelongsTo
    {
        return $this->belongsTo(HocKy::class, 'hoc_ky_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function phieuDanhGias(): HasMany
    {
        return $this->hasMany(PhieuDanhGia::class, 'dot_id');
    }

    public function moDongDots(): HasMany
    {
        return $this->hasMany(MoDongDot::class, 'dot_id');
    }

    public function giaHanThoiGians(): HasMany
    {
        return $this->hasMany(GiaHanThoiGian::class, 'dot_id');
    }

    public function dangMo(): bool
    {
        return $this->trang_thai === 'Đang mở';
    }
}
