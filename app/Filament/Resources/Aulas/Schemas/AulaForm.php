<?php

namespace App\Filament\Resources\Aulas\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AulaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación')
                    ->description('Datos básicos del aula')
                    ->icon('heroicon-o-home-modern')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre del aula')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: 101, Laboratorio A'),
                        Select::make('colegio_id')
                            ->label('Colegio')
                            ->relationship('colegio', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                    ]),
                Section::make('Capacidad y ubicación')
                    ->description('Detalles del espacio físico')
                    ->icon('heroicon-o-map-pin')
                    ->columns(2)
                    ->schema([
                        TextInput::make('capacidad')
                            ->label('Capacidad de estudiantes')
                            ->required()
                            ->numeric()
                            ->default(30)
                            ->minValue(1)
                            ->maxValue(200)
                            ->prefix('👥'),
                        TextInput::make('ubicacion')
                            ->label('Ubicación')
                            ->nullable()
                            ->maxLength(255)
                            ->placeholder('Ej: Pabellón B, Segundo piso'),
                    ]),
            ]);
    }
}
