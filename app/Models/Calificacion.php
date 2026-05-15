<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Calificacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'inscripcion_id',
        'periodo_evaluacion_id',
        'valor',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
        ];
    }

    public function inscripcion(): BelongsTo
    {
        return $this->belongsTo(InscripcionProduccion::class, 'inscripcion_id');
    }

    public function periodoEvaluacion(): BelongsTo
    {
        return $this->belongsTo(PeriodosEvaluacion::class, 'periodo_evaluacion_id');
    }
}
