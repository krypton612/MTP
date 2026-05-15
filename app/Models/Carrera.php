<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Carrera extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_anios',
    ];

    protected function casts(): array
    {
        return [
            'duracion_anios' => 'integer',
        ];
    }

    public function cursos(): HasMany
    {
        return $this->hasMany(Curso::class);
    }

    public function planesCurriculares(): HasMany
    {
        return $this->hasMany(PlanCurricular::class);
    }

    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class);
    }

    public function preinscripciones(): HasMany
    {
        return $this->hasMany(Preinscripcion::class);
    }
}
