<?php

namespace App\Filament\Resources\Grupos\Tables;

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

class GruposTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Grupo')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record): ?string => $record->anio?->nombre),
                TextColumn::make('periodo.nombre')
                    ->label('Período')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): ?string => match($state) {
                        'Activo' => 'success',
                        'Inactivo' => 'danger',
                        'Pendiente' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('cupo_maximo')
                    ->label('Cupo')
                    ->numeric()
                    ->sortable()
                    ->prefix('👥 '),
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
                SelectFilter::make('curso_id')
                    ->label('Filtrar por curso')
                    ->relationship('curso', 'nombre')
                    ->preload()
                    ->placeholder('Todos'),
                SelectFilter::make('periodo_id')
                    ->label('Filtrar por período')
                    ->relationship('periodo', 'nombre')
                    ->preload()
                    ->placeholder('Todos'),
                SelectFilter::make('estado_id')
                    ->label('Filtrar por estado')
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'grupo'))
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
