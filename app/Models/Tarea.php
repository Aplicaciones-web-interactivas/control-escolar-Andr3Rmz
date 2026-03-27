<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha_vencimiento',
        'grupo_id',
        'user_id',
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
    ];

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(grupo::class, 'grupo_id');
    }

    public function maestro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entregas(): HasMany
    {
        return $this->hasMany(Entrega::class, 'tarea_id');
    }
}
