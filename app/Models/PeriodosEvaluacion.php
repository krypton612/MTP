<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PeriodosEvaluacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'periodo_id',
        'fecha_inicio',
        'fecha_fin',
        'porcentaje',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin'    => 'date',
            'porcentaje'   => 'decimal:2',
        ];
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'periodo_evaluacion_id');
    }
}
