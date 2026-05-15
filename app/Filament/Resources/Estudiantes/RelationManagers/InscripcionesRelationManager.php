<?php

namespace App\Filament\Resources\Estudiantes\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InscripcionesRelationManager extends RelationManager
{
    protected static string $relationship = 'inscripciones';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('grupo_id')
                    ->label('Grupo')
                    ->relationship('grupo', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('fecha_inscripcion')
                    ->label('Fecha de inscripción')
                    ->required(),
                Select::make('estado_id')
                    ->label('Estado')
                    ->relationship('estado', 'nombre')
                    ->searchable()
                    ->required(),
                Textarea::make('observacion')
                    ->label('Observación')
                    ->maxLength(500),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('grupo.nombre')
            ->columns([
                TextColumn::make('grupo.nombre')
                    ->label('Grupo')
                    ->searchable(),
                TextColumn::make('fecha_inscripcion')
                    ->label('Fecha de inscripción')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->sortable(),
                TextColumn::make('observacion')
                    ->label('Observación')
                    ->limit(50),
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
