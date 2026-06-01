<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DonVi extends Model
{
    use HasFactory;

    protected $table = 'don_vi';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ma_don_vi',
        'ten_don_vi',
        'loai_don_vi',
        'don_vi_cha_id',
        'trang_thai',
    ];


    public function donViCha(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'don_vi_cha_id');
    }

    public function donViCon(): HasMany
    {
        return $this->hasMany(DonVi::class, 'don_vi_cha_id');
    }

    public function khoas(): HasMany
    {
        return $this->hasMany(Khoa::class, 'don_vi_id');
    }
    
}
