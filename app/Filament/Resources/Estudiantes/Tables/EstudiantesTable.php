<?php

namespace App\Filament\Resources\Estudiantes\Tables;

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

class EstudiantesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('persona.nombre')
                    ->label('Estudiante')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => 
                        trim(($record->persona?->nombre ?? '') . ' ' . ($record->persona?->apellido ?? ''))
                    )
                    ->weight('bold')
                    ->description(fn ($record): ?string => $record->persona?->ci),
                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->copyable()
                    ->sortable()
                    ->prefix('📚 '),
                TextColumn::make('carrera.nombre')
                    ->label('Carrera')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('anio_ingreso')
                    ->label('Ingreso')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): ?string => match($state) {
                        'Activo' => 'success',
                        'Inactivo' => 'danger',
                        'Pendiente' => 'warning',
                        default => 'gray',
                    }),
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
                SelectFilter::make('carrera_id')
                    ->label('Filtrar por carrera')
                    ->relationship('carrera', 'nombre')
                    ->preload()
                    ->placeholder('Todas'),
                SelectFilter::make('estado_id')
                    ->label('Filtrar por estado')
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'estudiante'))
                    ->preload()
                    ->placeholder('Todos'),
                TrashedFilter::make(),
            ])
            ->defaultSort('persona.nombre', 'asc')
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
