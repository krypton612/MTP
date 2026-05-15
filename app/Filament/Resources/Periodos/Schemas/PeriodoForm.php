<?php

namespace App\Filament\Resources\Periodos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PeriodoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Períodos')
                    ->tabs([
                        Tab::make('General')
                            ->icon('heroicon-o-home')
                            ->schema([
                                TextInput::make('nombre')
                                    ->label('Nombre del período')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Ej: Período 1, Q1'),
                                Select::make('anio_id')
                                    ->label('Año')
                                    ->relationship('anio', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),
                                DatePicker::make('fecha_inicio')
                                    ->label('Fecha de inicio')
                                    ->required()
                                    ->displayFormat('d/m/Y')
                                    ->native(false),
                                DatePicker::make('fecha_fin')
                                    ->label('Fecha de fin')
                                    ->required()
                                    ->displayFormat('d/m/Y')
                                    ->native(false),
                                Toggle::make('activo')
                                    ->label('Período activo')
                                    ->required()
                                    ->default(true),
                            ]),
                        Tab::make('Evaluaciones')
                            ->icon('heroicon-o-document-check')
                            ->schema([
                                Textarea::make('evaluaciones_info')
                                    ->label('Configuración de evaluaciones')
                                    ->nullable()
                                    ->rows(4)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Información sobre evaluaciones para este período...'),
                            ]),
                        Tab::make('Grupos')
                            ->icon('heroicon-o-users')
                            ->schema([
                                Textarea::make('grupos_info')
                                    ->label('Información de grupos')
                                    ->nullable()
                                    ->rows(3)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Grupos asignados a este período...'),
                            ]),
                    ]),
            ]);
    }
}
