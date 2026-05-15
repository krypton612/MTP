<?php

namespace App\Observers;

use App\Models\Estado;
use App\Models\Estudiante;
use App\Models\Preinscripcion;

class PreinscripcionObserver
{
    public function updated(Preinscripcion $preinscripcion): void
    {
        if (! $preinscripcion->wasChanged('estado_id')) {
            return;
        }

        $preinscripcion->loadMissing('estado');

        if ($preinscripcion->estado?->nombre !== 'Aprobado') {
            return;
        }

        $estadoActivo = Estado::where('tipo', 'estudiante')
            ->where('nombre', 'Activo')
            ->first();

        $estudiante = Estudiante::firstOrNew(['persona_id' => $preinscripcion->persona_id]);

        $estudiante->carrera_id   = $preinscripcion->carrera_id;
        $estudiante->anio_estudio = $preinscripcion->anio_estudio;
        $estudiante->anio_ingreso  = now()->year;

        if (! $estudiante->exists) {
            $estudiante->estado_id = $estadoActivo?->id;
        }

        $estudiante->save();
    }
}
