<?php

namespace App\Filament\Resources\Estudiantes\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;

class EstudianteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make('Información Personal')
                        ->description('Selecciona la persona')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('persona_id')
                                        ->label('Persona')
                                        ->relationship('persona', 'nombre')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                    TextInput::make('codigo')
                                        ->label('Código de estudiante')
                                        ->required()
                                        ->maxLength(50)
                                        ->placeholder('Ej: EST-2024-001'),
                                    TextInput::make('anio_ingreso')
                                        ->label('Año de ingreso')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1980)
                                        ->maxValue(2100),
                                ]),
                        ]),
                    Wizard\Step::make('Carrera')
                        ->description('Selecciona la carrera')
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
                                ]),
                        ]),
                    Wizard\Step::make('Estado')
                        ->description('Confirma el estado')
                        ->icon('heroicon-o-check-circle')
                        ->schema([
                            Section::make()
                                ->schema([
                                    Select::make('estado_id')
                                        ->label('Estado del estudiante')
                                        ->relationship('estado', 'nombre')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ])->skippable(),
            ]);
    }
}
