<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class horario extends Model
{
    protected $table = 'horarios';

    protected $fillable = [
        'materia_id',
        'dia',
        'hora_inicio',
        'hora_fin',
    ];

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(grupo::class, 'horario_id');
    }
}
