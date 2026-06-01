<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Khoa extends Model
{
    use HasFactory;

    protected $table = 'khoa';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ma_khoa',
        'ten_khoa',
        'don_vi_id',
        'trang_thai',
    ];


    public function donVi(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'don_vi_id');
    }

    public function nganhs(): HasMany
    {
        return $this->hasMany(Nganh::class, 'khoa_id');
    }
    
}
