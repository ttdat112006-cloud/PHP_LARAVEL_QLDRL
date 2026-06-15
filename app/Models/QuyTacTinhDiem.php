<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuyTacTinhDiem extends Model
{
    protected $table = 'quy_tac_tinh_diem';

    protected $fillable = [
        'ten_qt', 'mo_ta', 'tong_diem_max',
        'nguong_xuat_sac', 'nguong_tot', 'nguong_kha', 'nguong_tb',
        'ap_dung_tu', 'trang_thai', 'created_by',
    ];

    protected $casts = [
        'trang_thai' => 'boolean',
        'ap_dung_tu' => 'date',
    ];

    public function dotDanhGias(): HasMany
    {
        return $this->hasMany(DotDanhGia::class, 'quy_tac_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Xếp loại theo điểm */
    public function xepLoai(float $diem): string
    {
        return match (true) {
            $diem >= $this->nguong_xuat_sac => 'Xuất sắc',
            $diem >= $this->nguong_tot => 'Tốt',
            $diem >= $this->nguong_kha => 'Khá',
            $diem >= $this->nguong_tb => 'Trung bình',
            default => 'Yếu',
        };
    }
}
