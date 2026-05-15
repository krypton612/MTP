<?php

namespace App\Filament\Resources\Grupos\RelationManagers;

use Dom\Text;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfesorGruposRelationManager extends RelationManager
{
    protected static string $relationship = 'profesorGrupos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('profesor_id')
                    ->label('Docente')
                    ->relationship('profesor', 'titulo')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->persona->nombre} {$record->persona->apellido}")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                Select::make('rol')
                    ->label('Rol')
                    ->options([
                        'titular'  => 'Titular',
                        'auxiliar' => 'Auxiliar',
                        'suplente' => 'Suplente',
                    ])
                    ->default('titular')
                    ->required()
                    ->native(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('rol')
            ->columns([
                TextColumn::make('profesor.persona.nombre')
                    ->label('Nombre del docente')
                    ->searchable(),

                TextColumn::make('profesor.persona.apellido')
                    ->label('Apellido del docente')
                    ->searchable(),
                
                TextColumn::make('profesor.titulo')
                    ->label('Título académico')
                    ->searchable(),

                TextColumn::make('rol')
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
