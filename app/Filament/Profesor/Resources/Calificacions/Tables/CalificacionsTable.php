<?php

namespace App\Filament\Profesor\Resources\Calificacions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class CalificacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('inscripcion.estudiante.persona.nombre')
                    ->label('Estudiante')
                    ->formatStateUsing(fn ($state, $record): string =>
                        $record->inscripcion?->estudiante?->persona
                            ? "{$record->inscripcion->estudiante->persona->apellido} {$record->inscripcion->estudiante->persona->nombre}"
                            : '—'
                    )
                    ->searchable(query: fn ($query, string $search) =>
                        $query->whereHas('inscripcion.estudiante.persona', fn ($q) =>
                            $q->where('nombre', 'like', "%{$search}%")
                              ->orWhere('apellido', 'like', "%{$search}%")
                        )
                    )
                    ->sortable(['inscripcion.estudiante.persona.apellido'])
                    ->weight('semibold'),

                TextColumn::make('inscripcion.estudiante.codigo')
                    ->label('Código')
                    ->badge()
                    ->color('gray')
                    ->copyable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('inscripcion.grupo.curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('inscripcion.grupo.nombre')
                    ->label('Grupo')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('periodoEvaluacion.nombre')
                    ->label('Período')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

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

                TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->groups([
                Group::make('inscripcion.grupo.curso.nombre')
                    ->label('Curso')
                    ->collapsible(),
                Group::make('inscripcion.grupo.nombre')
                    ->label('Grupo')
                    ->collapsible(),
                Group::make('periodoEvaluacion.nombre')
                    ->label('Período de evaluación')
                    ->collapsible(),
            ])
            ->defaultGroup('inscripcion.grupo.curso.nombre')
            ->groupsInDropdownOnDesktop()
            ->filters([
                SelectFilter::make('periodo_evaluacion_id')
                    ->label('Período de evaluación')
                    ->relationship('periodoEvaluacion', 'nombre')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('inscripcion.estudiante.persona.apellido')
            ->striped()
            ->emptyStateIcon('heroicon-o-star')
            ->emptyStateHeading('Sin calificaciones')
            ->emptyStateDescription('Aún no has registrado calificaciones para tus grupos.');
    }
}
