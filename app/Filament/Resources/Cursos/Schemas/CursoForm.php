<?php

namespace App\Filament\Resources\Cursos\Schemas;

use Filament\Forms\Components\Select;
use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class CursoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Cursos')
                    ->tabs([
                        Tab::make('Información')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                TextInput::make('nombre')
                                    ->label('Nombre del curso')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Ej: Programación Web'),
                                MarkdownEditor::make('descripcion')
                                    ->label('Descripción')
                                    ->nullable()
                                    ->columnSpanFull()
                                    ->hintActions([
                                        AiGenerateAction::forField('descripcion', 'descripción del curso', 'Ej: Descripción del curso de Programación Web, contenidos y objetivos de aprendizaje...'),
                                    ]),
                                TextInput::make('creditos')
                                    ->label('Créditos')
                                    ->required()
                                    ->numeric()
                                    ->default(3)
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->suffix(' créditos'),
                                Select::make('carrera_id')
                                    ->label('Carrera')
                                    ->relationship('carrera', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),
                            ]),
                        Tab::make('Plan Curricular')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Textarea::make('plan_curricular_note')
                                    ->label('Observaciones del plan curricular')
                                    ->nullable()
                                    ->rows(4)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Contenido del plan curricular y requisitos...'),
                            ]),
                        Tab::make('Grupos')
                            ->icon('heroicon-o-users')
                            ->schema([
                                Textarea::make('grupos_info')
                                    ->label('Información sobre grupos')
                                    ->nullable()
                                    ->rows(3)
                                    ->autosize()
                                    ->columnSpanFull()
                                    ->placeholder('Información de los grupos asignados a este curso...'),
                            ]),
                    ]),
            ]);
    }
}
