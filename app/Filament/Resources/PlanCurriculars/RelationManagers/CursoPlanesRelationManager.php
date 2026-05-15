<?php

namespace App\Filament\Resources\PlanCurriculars\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;

class CursoPlanesRelationManager extends RelationManager
{
    protected static string $relationship = 'cursoPlanes';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('curso_id')
                    ->label('Curso')
                    ->relationship('curso', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('semestre')
                    ->label('Semestre')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(10)
                    ->required(),
                Toggle::make('obligatorio')
                    ->label('Obligatorio')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('curso.nombre')
            ->columns([
                TextColumn::make('curso.nombre')
                    ->label('Curso')
                    ->searchable(),
                TextColumn::make('semestre')
                    ->label('Semestre')
                    ->sortable(),
                BadgeColumn::make('obligatorio')
                    ->label('Obligatorio')
                    ->colors(['success' => true, 'danger' => false]),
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
