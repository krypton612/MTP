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
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificacionesRelationManager extends RelationManager
{
    protected static string $relationship = 'certificaciones';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('curso_id')
                    ->label('Curso')
                    ->relationship('curso', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                DatePicker::make('fecha_emision')
                    ->label('Fecha de emisión')
                    ->required()
                    ->displayFormat('d/m/Y')
                    ->native(false),
                TextInput::make('url_documento')
                    ->label('URL del documento')
                    ->nullable()
                    ->url()
                    ->maxLength(500),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('codigo')
            ->columns([
                TextColumn::make('codigo')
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
