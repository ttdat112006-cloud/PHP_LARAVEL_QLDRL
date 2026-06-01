<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LichSuDuyet extends Model
{
    use HasFactory;

    protected $table = 'lich_su_duyet';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'loai_doi_tuong',
        'doi_tuong_id',
        'cap_duyet',
        'hanh_dong',
        'diem_truoc',
        'diem_sau',
        'nguoi_thuc_hien_id',
        'ghi_chu',
    ];


    public function nguoiThucHien(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_thuc_hien_id');
    }
    
}
