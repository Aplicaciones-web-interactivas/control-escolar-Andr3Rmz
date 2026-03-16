<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class horario extends Model
{
    protected $table = 'horarios';

    protected $fillable = [
        'materia_id',
        'user_id',
        'dia',
        'hora_inicio',
        'hora_fin',
    ];

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
