<?php

namespace App\Filament\Resources\Grupos\RelationManagers;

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
use Filament\Forms\Components\TimePicker;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GrupoAulasRelationManager extends RelationManager
{
    protected static string $relationship = 'grupoAulas';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('aula_id')
                    ->label('Aula')
                    ->relationship('aula', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('dia_semana')
                    ->label('Día de la semana')
                    ->options([
                        'Lunes'     => 'Lunes',
                        'Martes'    => 'Martes',
                        'Miércoles' => 'Miércoles',
                        'Jueves'    => 'Jueves',
                        'Viernes'   => 'Viernes',
                        'Sábado'    => 'Sábado',
                        'Domingo'   => 'Domingo',
                    ])
                    ->required()
                    ->native(false),
                TimePicker::make('hora_inicio')
                    ->label('Hora inicio')
                    ->required()
                    ->seconds(false)
                    ->native(false),
                TimePicker::make('hora_fin')
                    ->label('Hora fin')
                    ->required()
                    ->seconds(false)
                    ->native(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('aula.nombre')
            ->columns([
                TextColumn::make('aula.nombre')
                    ->label('Aula')
                    ->searchable(),
                TextColumn::make('dia_semana')
                    ->label('Día')
                    ->sortable(),
                TextColumn::make('hora_inicio')
                    ->label('Inicio')
                    ->sortable(),
                TextColumn::make('hora_fin')
                    ->label('Fin')
                    ->sortable(),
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
