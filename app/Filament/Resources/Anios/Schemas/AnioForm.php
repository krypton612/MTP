<?php

namespace App\Filament\Resources\Anios\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del año')
                    ->description('Datos identificativos')
                    ->icon('heroicon-o-calendar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre del año')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: 2024, 2024-2025'),
                    ]),
                Section::make('Período de vigencia')
                    ->description('Fechas de inicio y finalización')
                    ->icon('heroicon-o-clock')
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
                Section::make('Estado')
                    ->description('Control de activación')
                    ->icon('heroicon-o-shield-check')
                    ->columns(1)
                    ->schema([
                        Toggle::make('activo')
                            ->label('Año activo')
                            ->required()
                            ->default(true)
                            ->helperText('Indica si este año está activo en el sistema'),
                    ]),
            ]);
    }
}
