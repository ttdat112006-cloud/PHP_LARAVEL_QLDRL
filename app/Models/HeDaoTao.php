<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HeDaoTao extends Model
{
    use HasFactory;

    protected $table = 'he_dao_tao';
    public $timestamps = false; // Disable default timestamps unless needed or handle custom

    protected $fillable = [
        'ma_he',
        'ten_he',
        'mo_ta',
        'trang_thai',
    ];


    public function lops(): HasMany
    {
        return $this->hasMany(Lop::class, 'he_dao_tao_id');
    }
    
}
