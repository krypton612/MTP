<?php

namespace App\Filament\Profesor\Resources\Calificacions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CalificacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('inscripcion.estudiante.persona.nombre')
                    ->label('Estudiante')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('inscripcion.estudiante.persona.apellido')
                    ->label('Apellido')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('inscripcion.grupo.curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('periodoEvaluacion.nombre')
                    ->label('Período')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('valor')
                    ->label('Nota')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('inscripcion.estudiante.persona.apellido');
    }
}
