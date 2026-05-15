<?php

namespace App\Filament\Resources\Personas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PersonaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información personal')
                    ->description('Datos identificativos')
                    ->icon('heroicon-o-user')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Juan'),
                        TextInput::make('apellido')
                            ->label('Apellido')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Pérez'),
                        DatePicker::make('fecha_nacimiento')
                            ->label('Fecha de nacimiento')
                            ->nullable()
                            ->displayFormat('d/m/Y')
                            ->native(false),
                        Select::make('genero')
                            ->label('Género')
                            ->options([
                                'Masculino' => 'Masculino',
                                'Femenino' => 'Femenino',
                                'Otro' => 'Otro',
                            ])
                            ->nullable()
                            ->native(false),
                    ]),
                Section::make('Documentación')
                    ->description('Identificación y documentos')
                    ->icon('heroicon-o-identification')
                    ->columns(1)
                    ->schema([
                        TextInput::make('ci')
                            ->label('Cédula de Identidad (C.I.)')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: 12345678-AB'),
                    ]),
                Section::make('Información de contacto')
                    ->description('Teléfono, email y ubicación')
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
                            ->placeholder('Ej: juan@example.com'),
                        Textarea::make('direccion')
                            ->label('Dirección')
                            ->nullable()
                            ->rows(2)
                            ->autosize()
                            ->columnSpanFull()
                            ->placeholder('Ej: Av. Principal 123, Apt. 5B'),
                    ]),
            ]);
    }
}
