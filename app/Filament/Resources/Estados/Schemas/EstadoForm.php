<?php

namespace App\Filament\Resources\Estados\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EstadoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información principal')
                    ->description('Datos básicos del estado')
                    ->icon('heroicon-o-information-circle')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre del estado')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Activo, Inactivo, Pendiente'),
                        TextInput::make('tipo')
                            ->label('Tipo')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: académico, administrativo'),
                    ]),
                Section::make('Configuración visual')
                    ->description('Apariencia del estado en el sistema')
                    ->icon('heroicon-o-palette')
                    ->columns(2)
                    ->schema([
                        ColorPicker::make('color')
                            ->label('Color')
                            ->nullable()
                            ->placeholder('Seleccionar color'),
                        TextInput::make('icono')
                            ->label('Ícono')
                            ->nullable()
                            ->placeholder('Ej: heroicon-o-check-circle')
                            ->helperText('Nombre del ícono Heroicon'),
                    ]),
            ]);
    }
}
