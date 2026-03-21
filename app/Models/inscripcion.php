<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class inscripcion extends Model
{
    protected $table = 'inscripcions';

    protected $fillable = [
        'usuario_id',
        'grupo_id',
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
