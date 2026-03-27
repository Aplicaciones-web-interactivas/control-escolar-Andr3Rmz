<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'clave_institucional',
        'password',
        'rol',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(inscripcion::class, 'usuario_id');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(calificacion::class, 'usuario_id');
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(grupo::class, 'user_id');
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'user_id');
    }

    public function entregas(): HasMany
    {
        return $this->hasMany(Entrega::class, 'usuario_id');
    }
}
