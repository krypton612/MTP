<?php

namespace App\Filament\Estudiante\Pages;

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

class MisInscripciones extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.estudiante.pages.mis-inscripciones';

    protected static ?string $navigationLabel = 'Mis Inscripciones';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocument;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocument;

    public function table(Table $table): Table
    {
        $estudiante = Estudiante::where('persona_id', auth()->user()?->persona_id)->first();

        return $table
            ->query(
                InscripcionProduccion::query()
                    ->with(['grupo.curso', 'grupo.anio', 'grupo.periodo', 'estado'])
                    ->when(
                        $estudiante,
                        fn (Builder $query) => $query->where('estudiante_id', $estudiante->id),
                        fn (Builder $query) => $query->whereRaw('1 = 0'),
                    )
            )
            ->columns([
                TextColumn::make('grupo.curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('grupo.nombre')
                    ->label('Grupo')
                    ->searchable(),
                TextColumn::make('grupo.anio.nombre')
                    ->label('Año')
                    ->sortable(),
                TextColumn::make('grupo.periodo.nombre')
                    ->label('Período')
                    ->sortable(),
                TextColumn::make('fecha_inscripcion')
                    ->label('Inscrito el')
                    ->date()
                    ->sortable(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge(),
            ])
            ->defaultSort('fecha_inscripcion', 'desc');
    }
}
