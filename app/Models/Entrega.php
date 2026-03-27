<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    protected $table = 'entregas';

    protected $fillable = [
        'tarea_id',
        'usuario_id',
        'ruta_archivo',
        'nombre_original',
        'revisada',
        'fecha_revision',
        'comentarios',
    ];

    protected $casts = [
        'revisada' => 'boolean',
        'fecha_revision' => 'datetime',
    ];

    public function tarea(): BelongsTo
    {
        return $this->belongsTo(Tarea::class, 'tarea_id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
