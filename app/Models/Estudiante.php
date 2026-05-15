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
        'colegio_origen',
        'anio_estudio',
    ];

    protected function casts(): array
    {
        return [
            'anio_ingreso' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Estudiante $estudiante) {
            if (empty($estudiante->codigo)) {
                $year = now()->year;
                $seq  = static::withTrashed()->whereYear('created_at', $year)->count() + 1;
                do {
                    $codigo = 'EST-' . $year . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
                    $seq++;
                } while (static::withTrashed()->where('codigo', $codigo)->exists());
                $estudiante->codigo = $codigo;
            }
        });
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
