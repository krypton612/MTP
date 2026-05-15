<?php

namespace App\Filament\Estudiante\Pages;

use App\Models\Calificacion;
use App\Models\Estudiante;
use App\Models\InscripcionProduccion;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MisCalificaciones extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.estudiante.pages.mis-calificaciones';

    protected static ?string $navigationLabel = 'Mis Calificaciones';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Star;

    public function table(Table $table): Table
    {
        $estudiante = Estudiante::where('persona_id', auth()->user()?->persona_id)->first();

        $inscripcionIds = $estudiante
            ? InscripcionProduccion::where('estudiante_id', $estudiante->id)->pluck('id')
            : collect();

        return $table
            ->query(
                Calificacion::query()
                    ->with(['inscripcion.grupo.curso', 'periodoEvaluacion'])
                    ->when(
                        $inscripcionIds->isNotEmpty(),
                        fn (Builder $query) => $query->whereIn('inscripcion_id', $inscripcionIds),
                        fn (Builder $query) => $query->whereRaw('1 = 0'),
                    )
            )
            ->columns([
                TextColumn::make('inscripcion.grupo.curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('inscripcion.grupo.nombre')
                    ->label('Grupo')
                    ->searchable(),
                TextColumn::make('periodoEvaluacion.nombre')
                    ->label('Período de Evaluación')
                    ->sortable(),
                TextColumn::make('valor')
                    ->label('Nota')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('observacion')
                    ->label('Observación')
                    ->limit(50)
                    ->toggleable(),
            ])
            ->defaultSort('inscripcion.grupo.curso.nombre');
    }
}
