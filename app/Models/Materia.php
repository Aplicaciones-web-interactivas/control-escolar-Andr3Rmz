<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Materia extends Model
{
    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'clave',
    ];

    public function horarios(): HasMany
    {
        return $this->hasMany(horario::class, 'materia_id');
    }

    public function deleteCascade(): bool
    {
        return DB::transaction(function () {
            $horarioIds = $this->horarios()->pluck('id');

            if ($horarioIds->isNotEmpty()) {
                $grupoIds = grupo::whereIn('horario_id', $horarioIds)->pluck('id');

                if ($grupoIds->isNotEmpty()) {
                    calificacion::whereIn('grupo_id', $grupoIds)->delete();
                    inscripcion::whereIn('grupo_id', $grupoIds)->delete();
                    grupo::whereIn('id', $grupoIds)->delete();
                }

                horario::whereIn('id', $horarioIds)->delete();
            }

            return (bool) $this->delete();
        });
    }
}
