<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class grupo extends Model
{
    protected $table = 'grupos';

    protected $fillable = [
        'horario_id',
        'user_id',
    ];

    public function horario(): BelongsTo
    {
        return $this->belongsTo(horario::class, 'horario_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(inscripcion::class, 'grupo_id');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(calificacion::class, 'grupo_id');
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'grupo_id');
    }
}
