<?php

namespace App\Filament\Resources\Profesors\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;

class ProfesorForm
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
                                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} — CI: {$record->ci}")
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                    TextInput::make('titulo')
                                        ->label('Título académico')
                                        ->nullable()
                                        ->maxLength(255)
                                        ->placeholder('Ej: Licenciado en Educación, Ingeniero'),
                                ]),
                        ]),
                    Wizard\Step::make('Especialidad')
                        ->description('Especifica la especialidad')
                        ->icon('heroicon-o-academic-cap')
                        ->schema([
                            Section::make()
                                ->schema([
                                    TextInput::make('especialidad')
                                        ->label('Especialidad')
                                        ->nullable()
                                        ->maxLength(255)
                                        ->placeholder('Ej: Matemáticas, Informática, Lengua')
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
                                        ->label('Estado del docente')
                                        ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'profesor'))
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false)
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ])
                ->columnSpanFull()
                ->skippable(),
            ]);
    }
}
