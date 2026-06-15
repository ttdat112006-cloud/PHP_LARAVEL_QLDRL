<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThongBaoDaDoc extends Model
{
    protected $table = 'thong_bao_da_doc';

    public $timestamps = false;

    protected $fillable = ['tb_id', 'user_id', 'doc_luc'];

    protected $casts = ['doc_luc' => 'datetime'];

    public function thongBao(): BelongsTo
    {
        return $this->belongsTo(ThongBao::class, 'tb_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
