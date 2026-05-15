<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanCurricular extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'carrera_id',
        'anio_id',
        'descripcion',
        'vigente',
    ];

    protected function casts(): array
    {
        return [
            'vigente' => 'boolean',
        ];
    }

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function anio(): BelongsTo
    {
        return $this->belongsTo(Anio::class);
    }

    public function cursoPlanes(): HasMany
    {
        return $this->hasMany(CursoPlan::class);
    }
}
