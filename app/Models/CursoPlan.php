<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CursoPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'plan_curricular_id',
        'curso_id',
        'semestre',
        'obligatorio',
    ];

    protected function casts(): array
    {
        return [
            'semestre'    => 'integer',
            'obligatorio' => 'boolean',
        ];
    }

    public function planCurricular(): BelongsTo
    {
        return $this->belongsTo(PlanCurricular::class);
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }
}
