<?php

namespace App\Filament\Resources\Calificacions\Tables;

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
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class CalificacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query
                ->join('inscripcion_produccions as ip_join', 'ip_join.id', '=', 'calificacions.inscripcion_id')
                ->select('calificacions.*', 'ip_join.anio_estudio as ip_anio_estudio', 'ip_join.estudiante_id as ip_estudiante_id')
                ->with([
                    'inscripcion.estudiante.persona',
                    'inscripcion.estudiante.carrera',
                    'inscripcion.grupo.curso',
                    'inscripcion.grupo.anio',
                    'periodoEvaluacion',
                ])
            )
            ->columns([
                TextColumn::make('inscripcion.estudiante.persona.nombre')
                    ->label('Estudiante')
                    ->formatStateUsing(fn ($state, $record): string =>
                        $record->inscripcion?->estudiante?->persona
                            ? "{$record->inscripcion->estudiante->persona->nombre} {$record->inscripcion->estudiante->persona->apellido}"
                            : '—'
                    )
                    ->searchable(query: fn ($query, string $search) =>
                        $query->whereHas('inscripcion.estudiante.persona', fn ($q) =>
                            $q->where('nombre', 'like', "%{$search}%")
                              ->orWhere('apellido', 'like', "%{$search}%")
                        )
                    )
                    ->sortable(['inscripcion.estudiante.persona.apellido']),

                TextColumn::make('inscripcion.estudiante.codigo')
                    ->label('Código')
                    ->badge()
                    ->copyable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('inscripcion.grupo.curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('inscripcion.estudiante.carrera.nombre')
                    ->label('Carrera')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->toggleable(),

                TextColumn::make('inscripcion.anio_estudio')
                    ->label('Año de estudio')
                    ->formatStateUsing(fn ($state): string => filled($state) ? match ((int) $state) {
                        1 => 'Primer Año',
                        2 => 'Segundo Año',
                        3 => 'Tercer Año',
                        default => "Año {$state}",
                    } : '—')
                    ->badge()
                    ->color(fn ($state): string => filled($state) ? match ((int) $state) {
                        1 => 'info',
                        2 => 'warning',
                        3 => 'success',
                        default => 'gray',
                    } : 'gray')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('periodoEvaluacion.nombre')
                    ->label('Período de evaluación')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('valor')
                    ->label('Nota')
                    ->numeric(decimalPlaces: 2)
                    ->sortable()
                    ->badge()
                    ->color(fn ($state): string => match (true) {
                        $state >= 70 => 'success',
                        $state >= 51 => 'warning',
                        default      => 'danger',
                    }),

                TextColumn::make('inscripcion.grupo.anio.nombre')
                    ->label('Año académico')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->groups([
                Group::make('ip_anio_estudio')
                    ->label('Año de estudio')
                    ->column('ip_join.anio_estudio')
                    ->getTitleFromRecordUsing(fn ($record): string =>
                        filled($record->inscripcion?->anio_estudio)
                            ? match ((int) $record->inscripcion->anio_estudio) {
                                1 => 'Primer Año',
                                2 => 'Segundo Año',
                                3 => 'Tercer Año',
                                default => "Año {$record->inscripcion->anio_estudio}",
                            }
                            : 'Sin año asignado'
                    )
                    ->scopeQueryByKeyUsing(fn ($query, ?string $key) =>
                        $query->where('ip_join.anio_estudio', filled($key) ? (int) $key : null)
                    )
                    ->orderQueryUsing(fn ($query, string $direction) =>
                        $query->orderBy('ip_join.anio_estudio', $direction)
                    ),

                Group::make('ip_estudiante_id')
                    ->label('Estudiante')
                    ->column('ip_join.estudiante_id')
                    ->getTitleFromRecordUsing(fn ($record): string =>
                        $record->inscripcion?->estudiante?->persona
                            ? "{$record->inscripcion->estudiante->persona->apellido} {$record->inscripcion->estudiante->persona->nombre} — {$record->inscripcion->estudiante->codigo}"
                            : '—'
                    )
                    ->scopeQueryByKeyUsing(fn ($query, ?string $key) =>
                        $query->where('ip_join.estudiante_id', (int) $key)
                    )
                    ->orderQueryUsing(fn ($query, string $direction) =>
                        $query->orderByRaw(
                            "(SELECT per.apellido || ' ' || per.nombre
                              FROM personas per
                              JOIN estudiantes est ON est.persona_id = per.id
                              WHERE est.id = ip_join.estudiante_id
                              LIMIT 1) {$direction}"
                        )
                    ),
            ])
            ->defaultGroup('ip_anio_estudio')
            ->groupsInDropdownOnDesktop()
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('anio_estudio')
                    ->label('Año de estudio')
                    ->options([
                        1 => 'Primer Año',
                        2 => 'Segundo Año',
                        3 => 'Tercer Año',
                    ])
                    ->query(fn ($query, array $data) =>
                        filled($data['value'])
                            ? $query->where('ip_join.anio_estudio', $data['value'])
                            : $query
                    ),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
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
