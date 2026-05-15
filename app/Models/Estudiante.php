<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estudiante extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'persona_id',
        'carrera_id',
        'codigo',
        'anio_ingreso',
        'estado_id',
    ];

    protected function casts(): array
    {
        return [
            'anio_ingreso' => 'integer',
        ];
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(InscripcionProduccion::class);
    }

    public function certificaciones(): HasMany
    {
        return $this->hasMany(Certificacion::class);
    }
}
