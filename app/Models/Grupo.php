<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grupo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'curso_id',
        'anio_id',
        'periodo_id',
        'cupo_maximo',
        'estado_id',
    ];

    protected function casts(): array
    {
        return [
            'cupo_maximo' => 'integer',
        ];
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    public function anio(): BelongsTo
    {
        return $this->belongsTo(Anio::class);
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    public function grupoAulas(): HasMany
    {
        return $this->hasMany(GrupoAula::class);
    }

    public function profesorGrupos(): HasMany
    {
        return $this->hasMany(ProfesorGrupo::class);
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(InscripcionProduccion::class);
    }
}
