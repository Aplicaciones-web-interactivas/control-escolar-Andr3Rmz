<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class grupo extends Model
{
    protected $table = 'grupos';

    protected $fillable = [
        'horario_id',
    ];

    public function horario(): BelongsTo
    {
        return $this->belongsTo(horario::class, 'horario_id');
    }
}
