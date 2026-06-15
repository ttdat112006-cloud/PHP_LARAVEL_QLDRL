<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ThongBao extends Model
{
    protected $table = 'thong_bao';

    protected $fillable = [
        'tieu_de', 'noi_dung', 'loai', 'dot_id', 'phieu_id', 'khieu_nai_id', 'muc_do',
        'doi_tuong_nhan', 'khoa_id', 'lop_id',
        'role_nhan', 'gui_boi', 'ngay_gui', 'tu_dong',
    ];

    protected $casts = [
        'ngay_gui' => 'datetime',
        'tu_dong' => 'boolean',
    ];

    public function guiBoi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gui_boi');
    }

    public function daDoc(): HasMany
    {
        return $this->hasMany(ThongBaoDaDoc::class, 'tb_id');
    }

    public function dot(): BelongsTo
    {
        return $this->belongsTo(DotDanhGia::class, 'dot_id');
    }

    public function phieu(): BelongsTo
    {
        return $this->belongsTo(PhieuDanhGia::class, 'phieu_id');
    }

    public function khieuNai(): BelongsTo
    {
        return $this->belongsTo(KhieuNai::class, 'khieu_nai_id');
    }
}
