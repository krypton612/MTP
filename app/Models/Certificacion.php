<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'estudiante_id',
        'curso_id',
        'fecha_emision',
        'codigo',
        'url_documento',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Certificacion $certificacion) {
            if (empty($certificacion->codigo)) {
                $year = now()->year;
                $seq  = static::withTrashed()->whereYear('created_at', $year)->count() + 1;
                do {
                    $codigo = 'CERT-' . $year . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
                    $seq++;
                } while (static::withTrashed()->where('codigo', $codigo)->exists());
                $certificacion->codigo = $codigo;
            }
        });
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }
}
