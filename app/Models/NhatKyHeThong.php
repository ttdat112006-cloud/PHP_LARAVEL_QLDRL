<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NhatKyHeThong extends Model
{
    protected $table = 'nhat_ky_he_thong';

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'hanh_dong', 'module', 'doi_tuong',
        'doi_tuong_id', 'mo_ta', 'du_lieu_cu', 'du_lieu_moi',
        'ip_address', 'user_agent',
    ];

    protected $casts = [
        'du_lieu_cu' => 'array',
        'du_lieu_moi' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
