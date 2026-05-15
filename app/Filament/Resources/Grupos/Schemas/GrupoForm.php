<?php

namespace App\Filament\Resources\Grupos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class GrupoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Grupos')
                    ->tabs([
                        Tab::make('General')
                            ->icon('heroicon-o-home')
                            ->schema([
                                TextInput::make('nombre')
                                    ->label('Nombre del grupo')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Ej: Grupo A, G1'),
                                Select::make('curso_id')
                                    ->label('Curso')
                                    ->relationship('curso', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),
                                Select::make('anio_id')
                                    ->label('Año')
                                    ->relationship('anio', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),
                                Select::make('periodo_id')
                                    ->label('Período')
                                    ->relationship('periodo', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),
                                TextInput::make('cupo_maximo')
                                    ->label('Cupo máximo')
                                    ->required()
                                    ->numeric()
                                    ->default(30)
                                    ->minValue(1)
                                    ->maxValue(200)
                                    ->prefix('👥'),
                                Select::make('estado_id')
                                    ->label('Estado')
                                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'grupo'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),
                            ]),
                        Tab::make('Horario')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                Textarea::make('horario_info')
                                    ->label('Información de horario')
                                    ->nullable()
                                    ->rows(4)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Días y horarios de clase para este grupo...'),
                            ]),
                        Tab::make('Docentes')
                            ->icon('heroicon-o-users')
                            ->schema([
                                Textarea::make('docentes_info')
                                    ->label('Docentes asignados')
                                    ->nullable()
                                    ->rows(3)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Docentes responsables de este grupo...'),
                            ]),
                        Tab::make('Aulas')
                            ->icon('heroicon-o-home-modern')
                            ->schema([
                                Textarea::make('aulas_info')
                                    ->label('Aulas asignadas')
                                    ->nullable()
                                    ->rows(3)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Aulas destinadas a este grupo...'),
                            ]),
                    ]),
            ]);
    }
}
