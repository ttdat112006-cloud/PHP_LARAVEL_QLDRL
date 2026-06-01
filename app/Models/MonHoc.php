<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MonHoc extends Model
{
    use HasFactory;

    protected $table = 'mon_hoc';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ma_mon_hoc',
        'ten_mon_hoc',
        'so_tin_chi',
        'trang_thai',
    ];


    public function lopHocPhans(): HasMany
    {
        return $this->hasMany(LopHocPhan::class, 'mon_hoc_id');
    }
    
}
