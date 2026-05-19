<?php

namespace App\Filament\Resources\Preinscripcions\Schemas;

use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;

class PreinscripcionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make('Solicitante')
                        ->description('Información del postulante')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('persona_id')
                                        ->label('Persona')
                                        ->relationship('persona', 'nombre')
                                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} — CI: {$record->ci}")
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                    DatePicker::make('fecha_solicitud')
                                        ->label('Fecha de solicitud')
                                        ->required()
                                        ->displayFormat('d/m/Y')
                                        ->native(false),
                                ]),
                        ]),
                    Wizard\Step::make('Carrera y Año')
                        ->description('Selecciona carrera y año')
                        ->icon('heroicon-o-academic-cap')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('carrera_id')
                                        ->label('Carrera')
                                        ->relationship('carrera', 'nombre')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                    Select::make('anio_id')
                                        ->label('Año académico')
                                        ->relationship('anio', 'nombre')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false),
                                    Select::make('anio_estudio')
                                        ->label('Año de estudio')
                                        ->options([
                                            1 => 'Primer Año',
                                            2 => 'Segundo Año',
                                            3 => 'Tercer Año',
                                        ])
                                        ->required()
                                        ->native(false),
                                ]),
                        ]),
                    Wizard\Step::make('Revisión')
                        ->description('Confirma y valida')
                        ->icon('heroicon-o-check-circle')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('estado_id')
                                        ->label('Estado')
                                        ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'preinscripcion'))
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                    MarkdownEditor::make('observacion')
                                        ->label('Observaciones')
                                        ->nullable()
                                        ->columnSpanFull()
                                        ->hintActions([
                                            AiGenerateAction::forField('observacion', 'observación de preinscripción', 'Ej: Observaciones sobre la solicitud de preinscripción, motivos o recomendaciones...'),
                                        ]),
                                ]),
                        ]),
                ])
                ->columnSpanFull()
                ->skippable(),
            ]);
    }
}
