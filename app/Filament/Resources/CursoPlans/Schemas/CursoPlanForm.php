<?php

namespace App\Filament\Resources\CursoPlans\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CursoPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Asignación en el plan')
                    ->description('Vinculación de curso al plan curricular')
                    ->icon('heroicon-o-link')
                    ->columns(2)
                    ->schema([
                        Select::make('plan_curricular_id')
                            ->label('Plan curricular')
                            ->relationship('planCurricular', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                        Select::make('curso_id')
                            ->label('Curso')
                            ->relationship('curso', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                    ]),
                Section::make('Detalles')
                    ->description('Información académica')
                    ->icon('heroicon-o-information-circle')
                    ->columns(2)
                    ->schema([
                        TextInput::make('semestre')
                            ->label('Semestre/Año')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),
                        Toggle::make('obligatorio')
                            ->label('Curso obligatorio')
                            ->required()
                            ->default(true),
                    ]),
            ]);
    }
}
