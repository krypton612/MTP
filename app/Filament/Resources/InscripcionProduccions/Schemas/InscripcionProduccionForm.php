<?php

namespace App\Filament\Resources\InscripcionProduccions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                                        ->columnSpanFull(),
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
                                    Textarea::make('observacion')
                                        ->label('Observaciones')
                                        ->nullable()
                                        ->rows(3)
                                        ->autosize()
                                        ->columnSpanFull()
                                        ->placeholder('Observaciones sobre la inscripción...'),
                                ]),
                        ]),
                ])->skippable(),
            ]);
    }
}
