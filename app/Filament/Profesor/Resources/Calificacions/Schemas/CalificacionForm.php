<?php

namespace App\Filament\Profesor\Resources\Calificacions\Schemas;

use App\Filament\Actions\AiGenerateAction;
use App\Models\InscripcionProduccion;
use App\Models\Profesor;
use App\Models\ProfesorGrupo;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CalificacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Estudiante y período')
                    ->description('Selecciona el estudiante y el período a calificar')
                    ->icon('heroicon-o-user')
                    ->columns(2)
                    ->schema([
                        Select::make('inscripcion_id')
                            ->label('Estudiante')
                            ->options(static function (): array {
                                $user = auth()->user();
                                $profesor = $user?->persona_id
                                    ? Profesor::where('persona_id', $user->persona_id)->first()
                                    : null;

                                if (! $profesor) {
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
                                            $inscripcion->estudiante->persona->apellido ?? '',
                                            $inscripcion->estudiante->persona->nombre ?? '',
                                            $inscripcion->grupo->curso->nombre ?? ''
                                        ),
                                    ])
                                    ->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->native(false)
                            ->columnSpanFull(),

                        Select::make('periodo_evaluacion_id')
                            ->label('Período de evaluación')
                            ->relationship('periodoEvaluacion', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),

                        TextInput::make('valor')
                            ->label('Nota (0 – 100)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('pts'),
                    ]),

                Section::make('Observaciones')
                    ->description('Comentarios sobre el desempeño del estudiante')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->collapsed()
                    ->schema([
                        MarkdownEditor::make('observacion')
                            ->label('Observación')
                            ->nullable()
                            ->columnSpanFull()
                            ->hintActions([
                                AiGenerateAction::forField('observacion', 'observación de calificación', 'Ej: Observaciones sobre el desempeño del estudiante en este parcial...'),
                            ]),
                    ]),
            ]);
    }
}
