<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preinscripcion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'persona_id',
        'carrera_id',
        'anio_id',
        'fecha_solicitud',
        'estado_id',
        'observacion',
        'anio_estudio',
    ];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'date',
            'anio_estudio'    => 'integer',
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

    public function anio(): BelongsTo
    {
        return $this->belongsTo(Anio::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }
}
