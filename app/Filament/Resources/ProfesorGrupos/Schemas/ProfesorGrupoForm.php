<?php

namespace App\Filament\Resources\ProfesorGrupos\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfesorGrupoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Asignación de docencia')
                    ->description('Relación docente-grupo')
                    ->icon('heroicon-o-link')
                    ->columns(2)
                    ->schema([
                        Select::make('profesor_id')
                            ->label('Docente')
                            ->relationship('profesor', 'titulo')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->persona->nombre} {$record->persona->apellido}")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                        Select::make('grupo_id')
                            ->label('Grupo')
                            ->relationship('grupo', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                    ]),
                Section::make('Rol')
                    ->description('Función dentro del grupo')
                    ->icon('heroicon-o-shield-check')
                    ->columns(1)
                    ->schema([
                        TextInput::make('rol')
                            ->label('Rol')
                            ->required()
                            ->maxLength(255)
                            ->default('titular')
                            ->placeholder('Ej: Titular, Auxiliar'),
                    ]),
            ]);
    }
}
