<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estado extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'tipo',
        'color',
        'icono',
    ];

    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class);
    }

    public function profesores(): HasMany
    {
        return $this->hasMany(Profesor::class);
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(Grupo::class);
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(InscripcionProduccion::class);
    }

    public function preinscripciones(): HasMany
    {
        return $this->hasMany(Preinscripcion::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
