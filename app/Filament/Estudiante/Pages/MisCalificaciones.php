<?php

namespace App\Filament\Estudiante\Pages;

use App\Models\Calificacion;
use App\Models\Carrera;
use App\Models\Estudiante;
use App\Models\InscripcionProduccion;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class MisCalificaciones extends Page
{
    protected string $view = 'filament.estudiante.pages.mis-calificaciones';

    protected static ?string $navigationLabel = 'Mis Calificaciones';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Star;

    protected static string|\UnitEnum|null $navigationGroup = 'Mi Académico';

    protected static ?int $navigationSort = 2;

    protected ?string $heading = 'Mis Calificaciones';

    public static function getNavigationBadge(): ?string
    {
        $personaId = auth()->user()?->persona_id;
        if (! $personaId) {
            return null;
        }
        $estudiante = \App\Models\Estudiante::where('persona_id', $personaId)->first();
        if (! $estudiante) {
            return null;
        }
        $inscripcionIds = \App\Models\InscripcionProduccion::where('estudiante_id', $estudiante->id)->pluck('id');
        $count = \App\Models\Calificacion::whereIn('inscripcion_id', $inscripcionIds)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'info';
    }

    protected ?string $subheading = 'Notas por materia y período de evaluación';

    public ?int $anioEstudio = null;

    public ?int $carreraId = null;

    public function mount(): void
    {
        $estudiante = $this->getEstudiante();
        if ($estudiante) {
            $this->carreraId = $estudiante->carrera_id;
        }
    }

    protected function getEstudiante(): ?Estudiante
    {
        return Estudiante::where('persona_id', auth()->user()?->persona_id)
            ->with('carrera')
            ->first();
    }

    public function getCarrerasOptions(): array
    {
        $estudiante = $this->getEstudiante();
        if (! $estudiante) {
            return [];
        }

        $carreraIds = InscripcionProduccion::where('estudiante_id', $estudiante->id)
            ->with('grupo.curso')
            ->get()
            ->pluck('grupo.curso.carrera_id')
            ->push($estudiante->carrera_id)
            ->filter()
            ->unique();

        return Carrera::whereIn('id', $carreraIds)
            ->orderBy('nombre')
            ->pluck('nombre', 'id')
            ->toArray();
    }

    public function getPivotData(): array
    {
        $empty = ['periodos' => collect(), 'rows' => collect(), 'hasData' => false];

        if (! $this->anioEstudio) {
            return $empty;
        }

        $estudiante = $this->getEstudiante();
        if (! $estudiante) {
            return $empty;
        }

        $inscripciones = InscripcionProduccion::where('estudiante_id', $estudiante->id)
            ->where('anio_estudio', $this->anioEstudio)
            ->when($this->carreraId, fn ($q) =>
                $q->whereHas('grupo.curso', fn ($q2) => $q2->where('carrera_id', $this->carreraId))
            )
            ->with('grupo.curso')
            ->get();

        $inscripcionIds = $inscripciones->pluck('id');

        if ($inscripcionIds->isEmpty()) {
            return $empty;
        }

        $calificaciones = Calificacion::whereIn('inscripcion_id', $inscripcionIds)
            ->with(['periodoEvaluacion'])
            ->get();

        $periodos = $calificaciones
            ->pluck('periodoEvaluacion')
            ->filter()
            ->unique('id')
            ->sortBy('id')
            ->values();

        $cursos = $inscripciones
            ->pluck('grupo.curso')
            ->filter()
            ->unique('id')
            ->sortBy('nombre')
            ->values();

        $rows = $cursos->map(function ($curso) use ($calificaciones, $periodos, $inscripciones) {
            $cursoInscripcionIds = $inscripciones
                ->filter(fn ($i) => $i->grupo?->curso_id === $curso->id)
                ->pluck('id')
                ->toArray();

            $notas = [];
            foreach ($periodos as $periodo) {
                $calificacion = $calificaciones
                    ->whereIn('inscripcion_id', $cursoInscripcionIds)
                    ->where('periodo_evaluacion_id', $periodo->id)
                    ->first();
                $notas[$periodo->id] = $calificacion?->valor !== null
                    ? (float) $calificacion->valor
                    : null;
            }

            $notasValidas = collect($notas)->filter(fn ($n) => $n !== null);
            $promedio = $notasValidas->isNotEmpty()
                ? round((float) $notasValidas->avg(), 2)
                : null;

            return [
                'curso'    => $curso->nombre,
                'notas'    => $notas,
                'promedio' => $promedio,
            ];
        });

        return [
            'periodos' => $periodos,
            'rows'     => $rows,
            'hasData'  => $rows->isNotEmpty(),
        ];
    }

    public function getNombreAnio(): string
    {
        return match ($this->anioEstudio) {
            1       => 'Primer Año',
            2       => 'Segundo Año',
            3       => 'Tercer Año',
            default => "Año {$this->anioEstudio}",
        };
    }

    protected function getViewData(): array
    {
        return [
            'pivot'           => $this->getPivotData(),
            'carrerasOptions' => $this->getCarrerasOptions(),
            'nombreAnio'      => $this->anioEstudio ? $this->getNombreAnio() : '',
        ];
    }
}
