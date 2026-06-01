<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Nganh extends Model
{
    use HasFactory;

    protected $table = 'nganh';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'khoa_id',
        'ma_nganh',
        'ten_nganh',
        'trang_thai',
    ];


    public function khoa(): BelongsTo
    {
        return $this->belongsTo(Khoa::class, 'khoa_id');
    }

    public function lops(): HasMany
    {
        return $this->hasMany(Lop::class, 'nganh_id');
    }
    
}
