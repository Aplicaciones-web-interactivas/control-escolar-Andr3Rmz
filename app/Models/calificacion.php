<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class calificacion extends Model
{
    protected $table = 'calificacions';

    protected $fillable = [
        'grupo_id',
        'usuario_id',
        'calificacion',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(grupo::class, 'grupo_id');
    }
}
