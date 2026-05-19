<?php

namespace App\Filament\Resources\InscripcionProduccions\Schemas;

use App\Filament\Actions\AiGenerateAction;
use App\Models\Estudiante;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;

class InscripcionProduccionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make('Estudiante')
                        ->description('Selecciona el estudiante')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('estudiante_id')
                                        ->label('Estudiante')
                                        ->relationship('estudiante', 'codigo', fn ($query) => $query->with('persona'))
                                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->codigo} — {$record->persona->nombre} {$record->persona->apellido}")
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->live()
                                        ->afterStateUpdated(function ($state, $set) {
                                            $set('anio_estudio', $state
                                                ? Estudiante::find($state)?->anio_estudio
                                                : null
                                            );
                                        })
                                        ->columnSpanFull(),

                                    Placeholder::make('anio_estudio_preview')
                                        ->label('Año de estudio (snapshot al inscribir)')
                                        ->content(fn ($get): string =>
                                            filled($get('anio_estudio'))
                                                ? match ((int) $get('anio_estudio')) {
                                                    1 => 'Primer Año',
                                                    2 => 'Segundo Año',
                                                    3 => 'Tercer Año',
                                                    default => "Año {$get('anio_estudio')}",
                                                }
                                                : '— Sin año asignado al estudiante —'
                                        )
                                        ->columnSpanFull(),

                                    Hidden::make('anio_estudio'),
                                ]),
                        ]),
                    Wizard\Step::make('Grupo')
                        ->description('Asigna el grupo')
                        ->icon('heroicon-o-users')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('grupo_id')
                                        ->label('Grupo')
                                        ->relationship('grupo', 'nombre')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                    DatePicker::make('fecha_inscripcion')
                                        ->label('Fecha de inscripción')
                                        ->required()
                                        ->displayFormat('d/m/Y')
                                        ->native(false),
                                ]),
                        ]),
                    Wizard\Step::make('Confirmación')
                        ->description('Confirma la inscripción')
                        ->icon('heroicon-o-check-circle')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('estado_id')
                                        ->label('Estado')
                                        ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'inscripcion'))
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
                                            AiGenerateAction::forField('observacion', 'observación de inscripción', 'Ej: Observaciones sobre la inscripción de este estudiante en el grupo...'),
                                        ]),
                                ]),
                        ]),
                ])->skippable(),
            ]);
    }
}
