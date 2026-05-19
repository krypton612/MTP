<?php

namespace App\Filament\Resources\Carreras\Schemas;

use Filament\Schemas\Components\Section;
use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CarreraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de la carrera')
                    ->description('Datos identificativos')
                    ->icon('heroicon-o-academic-cap')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre de la carrera')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Ingeniería en Sistemas'),
                        TextInput::make('duracion_anios')
                            ->label('Duración (años)')
                            ->required()
                            ->numeric()
                            ->default(5)
                            ->minValue(1)
                            ->maxValue(10)
                            ->suffix(' años'),
                    ]),
                Section::make('Descripción')
                    ->description('Información adicional y objetivos')
                    ->icon('heroicon-o-document-text')
                    ->columns(1)
                    ->schema([
                        MarkdownEditor::make('descripcion')
                            ->label('Descripción')
                            ->nullable()
                            ->columnSpanFull()
                            ->hintActions([
                                AiGenerateAction::forField('descripcion', 'descripción de la carrera', 'Ej: Descripción de la carrera de Técnico en Computación, objetivos y perfil profesional...'),
                            ]),
                    ]),
            ]);
    }
}
