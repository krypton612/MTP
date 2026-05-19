<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InscripcionProduccion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'estudiante_id',
        'grupo_id',
        'fecha_inscripcion',
        'anio_estudio',
        'estado_id',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inscripcion' => 'date',
            'anio_estudio'      => 'integer',
        ];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'inscripcion_id');
    }
}
