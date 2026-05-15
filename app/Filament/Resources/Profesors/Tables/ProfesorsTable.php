<?php

namespace App\Filament\Resources\Profesors\Tables;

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

class ProfesorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('persona.nombre')
                    ->label('Docente')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->formatStateUsing(fn ($state, $record) => 
                        trim(($record->persona?->nombre ?? '') . ' ' . ($record->persona?->apellido ?? ''))
                    )
                    ->description(fn ($record): ?string => $record->persona?->ci),

                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->placeholder('—')
                    ->limit(30),
                TextColumn::make('especialidad')
                    ->label('Especialidad')
                    ->searchable()
                    ->badge()
                    ->placeholder('—'),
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
                SelectFilter::make('especialidad')
                    ->label('Filtrar por especialidad')
                    ->options([
                        'Matemáticas' => 'Matemáticas',
                        'Informática' => 'Informática',
                        'Lengua' => 'Lengua',
                        'Ciencias' => 'Ciencias',
                    ])
                    ->placeholder('Todas'),
                SelectFilter::make('estado_id')
                    ->label('Filtrar por estado')
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'profesor'))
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
