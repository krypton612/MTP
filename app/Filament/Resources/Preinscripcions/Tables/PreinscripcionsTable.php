<?php

namespace App\Filament\Resources\Preinscripcions\Tables;

use App\Models\Estado;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PreinscripcionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('persona.nombre')
                    ->label('Solicitante')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => 
                        trim(($record->persona?->nombre ?? '') . ' ' . ($record->persona?->apellido ?? ''))
                    )
                    ->weight('bold'),
                TextColumn::make('carrera.nombre')
                    ->label('Carrera')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('anio.nombre')
                    ->label('Año académico')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('anio_estudio')
                    ->label('Año de estudio')
                    ->formatStateUsing(fn ($state): string => match ((int) $state) {
                        1 => 'Primer Año',
                        2 => 'Segundo Año',
                        3 => 'Tercer Año',
                        default => "Año {$state}",
                    })
                    ->sortable(),
                TextColumn::make('colegio_origen')
                    ->label('Colegio de origen')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('fecha_solicitud')
                    ->label('Solicitud')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): ?string => match($state) {
                        'Aprobado' => 'success',
                        'Rechazado' => 'danger',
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
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'preinscripcion'))
                    ->preload()
                    ->placeholder('Todos'),
                TrashedFilter::make(),
            ])
            ->defaultSort('fecha_solicitud', 'desc')
            ->recordActions([
                Action::make('aprobar')
                    ->label('Aprobar')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->estado?->nombre === 'Pendiente')
                    ->action(function ($record) {
                        $estado = Estado::where('nombre', 'Aprobado')
                            ->where('tipo', 'preinscripcion')
                            ->first();

                        if ($estado) {
                            $record->estado_id = $estado->id;
                            $record->save();
                        }

                        Notification::make()
                            ->title('Preinscripción aprobada')
                            ->success()
                            ->send();
                    }),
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
