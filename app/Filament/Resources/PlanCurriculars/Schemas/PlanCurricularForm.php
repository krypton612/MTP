<?php

namespace App\Filament\Resources\PlanCurriculars\Schemas;

use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PlanCurricularForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Plan Curricular')
                    ->tabs([
                        Tab::make('Datos')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        TextInput::make('nombre')
                                            ->label('Nombre del plan')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Ej: Plan 2024-2025'),
                                        Select::make('carrera_id')
                                            ->label('Carrera')
                                            ->relationship('carrera', 'nombre')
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
                                    ]),
                            ]),
                        Tab::make('Descripción')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        MarkdownEditor::make('descripcion')
                                            ->label('Descripción')
                                            ->nullable()
                                            ->columnSpanFull()
                                            ->hintActions([
                                                AiGenerateAction::forField('descripcion', 'descripción del plan curricular', 'Ej: Descripción del plan curricular 2026, estructura académica y materias incluidas...'),
                                            ]),
                                    ]),
                            ]),
                        Tab::make('Vigencia')
                            ->icon('heroicon-o-check-circle')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        Toggle::make('vigente')
                                            ->label('Plan vigente')
                                            ->required()
                                            ->default(true),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
