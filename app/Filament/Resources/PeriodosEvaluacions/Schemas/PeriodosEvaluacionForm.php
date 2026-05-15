<?php

namespace App\Filament\Resources\PeriodosEvaluacions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PeriodosEvaluacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información')
                    ->description('Datos del período de evaluación')
                    ->icon('heroicon-o-document-check')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Evaluación 1, Parcial 1'),
                        Select::make('periodo_id')
                            ->label('Período')
                            ->relationship('periodo', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                    ]),
                Section::make('Fechas')
                    ->description('Rango de evaluación')
                    ->icon('heroicon-o-calendar')
                    ->columns(2)
                    ->schema([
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
                    ]),
                Section::make('Ponderación')
                    ->description('Porcentaje en la calificación')
                    ->icon('heroicon-o-chart-pie')
                    ->columns(1)
                    ->schema([
                        TextInput::make('porcentaje')
                            ->label('Porcentaje')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix(' %'),
                    ]),
            ]);
    }
}
