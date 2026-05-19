<?php

namespace App\Filament\Resources\Carreras\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use App\Filament\Actions\AiGenerateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CursosRelationManager extends RelationManager
{
    protected static string $relationship = 'cursos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required()
                    ->maxLength(255),
                MarkdownEditor::make('descripcion')
                    ->label('Descripción')
                    ->nullable()
                    ->columnSpanFull()
                    ->hintActions([
                        AiGenerateAction::forField('descripcion', 'descripción del curso', 'Ej: Descripción y objetivos del curso para esta carrera...'),
                    ]),
                TextInput::make('creditos')
                    ->label('Créditos')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(20)
                    ->default(4),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nombre')
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
