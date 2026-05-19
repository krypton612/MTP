<?php

namespace App\Filament\Resources\Calificacions\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CalificacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Inscripción y Período')
                    ->description('Datos de evaluación')
                    ->icon('heroicon-o-document-check')
                    ->columns(2)
                    ->schema([
                        Select::make('inscripcion_id')
                            ->label('Inscripción')
                            ->relationship('inscripcion', 'id', fn ($query) => $query->with(['estudiante.persona', 'grupo.curso']))
                            ->getOptionLabelFromRecordUsing(fn ($record) => sprintf(
                                '%s %s — %s',
                                $record->estudiante->persona->nombre ?? '',
                                $record->estudiante->persona->apellido ?? '',
                                $record->grupo->curso->nombre ?? ''
                            ))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                        Select::make('periodo_evaluacion_id')
                            ->label('Período de evaluación')
                            ->relationship('periodoEvaluacion', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                    ]),
                Section::make('Calificación')
                    ->description('Nota y observaciones')
                    ->icon('heroicon-o-star')
                    ->columns(2)
                    ->schema([
                        TextInput::make('valor')
                            ->label('Valor/Calificación')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix(' pts'),
                    ]),
                Section::make('Observaciones')
                    ->description('Comentarios adicionales')
                    ->icon('heroicon-o-pencil')
                    ->columns(1)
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
