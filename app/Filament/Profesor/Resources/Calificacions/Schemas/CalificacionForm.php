<?php

namespace App\Filament\Profesor\Resources\Calificacions\Schemas;

use App\Models\InscripcionProduccion;
use App\Models\Profesor;
use App\Models\ProfesorGrupo;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CalificacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('inscripcion_id')
                    ->label('Estudiante')
                    ->options(static function (): array {
                        $user = auth()->user();
                        $profesor = $user?->persona_id
                            ? Profesor::where('persona_id', $user->persona_id)->first()
                            : null;

                        if (!$profesor) {
                            return [];
                        }

                        $grupoIds = ProfesorGrupo::where('profesor_id', $profesor->id)
                            ->pluck('grupo_id');

                        return InscripcionProduccion::whereIn('grupo_id', $grupoIds)
                            ->with(['estudiante.persona', 'grupo.curso'])
                            ->get()
                            ->mapWithKeys(fn ($inscripcion) => [
                                $inscripcion->id => sprintf(
                                    '%s %s — %s',
                                    $inscripcion->estudiante->persona->nombre ?? '',
                                    $inscripcion->estudiante->persona->apellido ?? '',
                                    $inscripcion->grupo->curso->nombre ?? ''
                                ),
                            ])
                            ->toArray();
                    })
                    ->searchable()
                    ->required(),

                Select::make('periodo_evaluacion_id')
                    ->label('Período de Evaluación')
                    ->relationship('periodoEvaluacion', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('valor')
                    ->label('Calificación')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),

                Textarea::make('observacion')
                    ->label('Observación')
                    ->columnSpanFull(),
            ]);
    }
}
