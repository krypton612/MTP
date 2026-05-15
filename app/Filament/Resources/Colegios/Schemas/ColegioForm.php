<?php

namespace App\Filament\Resources\Colegios\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ColegioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación')
                    ->description('Datos del colegio')
                    ->icon('heroicon-o-building-office')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre del colegio')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Colegio Nacional'),
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->imageEditor()
                            ->nullable()
                            ->directory('colegios')
                            ->visibility('public'),
                    ]),
                Section::make('Información de contacto')
                    ->description('Datos para comunicación')
                    ->icon('heroicon-o-envelope')
                    ->columns(2)
                    ->schema([
                        TextInput::make('telefono')
                            ->label('Teléfono')
                            ->tel()
                            ->nullable()
                            ->placeholder('Ej: +591 74563212'),
                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->nullable()
                            ->placeholder('Ej: admin@colegio.edu.bo'),
                    ]),
                Section::make('Ubicación')
                    ->description('Dirección del colegio')
                    ->icon('heroicon-o-map-pin')
                    ->columns(1)
                    ->schema([
                        Textarea::make('direccion')
                            ->label('Dirección')
                            ->nullable()
                            ->rows(3)
                            ->autosize()
                            ->columnSpanFull()
                            ->placeholder('Dirección completa del colegio...'),
                    ]),
            ]);
    }
}
