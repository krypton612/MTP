<?php

namespace App\Filament\Resources\Periodos\RelationManagers;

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
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GruposRelationManager extends RelationManager
{
    protected static string $relationship = 'grupos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required()
                    ->maxLength(255),
                Select::make('curso_id')
                    ->label('Curso')
                    ->relationship('curso', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                Select::make('anio_id')
                    ->label('Año académico')
                    ->relationship('anio', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                TextInput::make('cupo_maximo')
                    ->label('Cupo máximo')
                    ->required()
                    ->numeric()
                    ->default(30)
                    ->minValue(1),
                Select::make('estado_id')
                    ->label('Estado')
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'grupo'))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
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
