<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ThongBao extends Model
{
    use HasFactory;

    protected $table = 'thong_bao';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'tieu_de',
        'noi_dung',
        'nguoi_tao_id',
        'loai_thong_bao',
        'thoi_gian_gui',
        'trang_thai',
    ];


    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_tao_id');
    }
    
}
