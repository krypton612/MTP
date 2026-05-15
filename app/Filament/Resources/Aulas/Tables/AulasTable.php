<?php

namespace App\Filament\Resources\Aulas\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AulasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Aula')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('colegio.nombre')
                    ->label('Colegio')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('capacidad')
                    ->label('Capacidad')
                    ->numeric()
                    ->sortable()
                    ->prefix('👥 '),
                TextColumn::make('ubicacion')
                    ->label('Ubicación')
                    ->searchable()
                    ->placeholder('—')
                    ->limit(30),
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('colegio_id')
                    ->label('Filtrar por colegio')
                    ->relationship('colegio', 'nombre')
                    ->preload()
                    ->placeholder('Todos'),
                TrashedFilter::make(),
            ])
            ->defaultSort('nombre', 'asc')
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
