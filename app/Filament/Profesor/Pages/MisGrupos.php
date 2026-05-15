<?php

namespace App\Filament\Profesor\Pages;

use App\Models\Profesor;
use App\Models\ProfesorGrupo;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MisGrupos extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.profesor.pages.mis-grupos';

    protected static ?string $navigationLabel = 'Mis Grupos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;

    public function table(Table $table): Table
    {
        $profesor = Profesor::where('persona_id', auth()->user()?->persona_id)->first();

        return $table
            ->query(
                ProfesorGrupo::query()
                    ->with(['grupo.curso', 'grupo.anio', 'grupo.periodo', 'grupo.estado'])
                    ->when(
                        $profesor,
                        fn (Builder $query) => $query->where('profesor_id', $profesor->id),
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
                    ->searchable()
                    ->sortable(),
                TextColumn::make('grupo.anio.nombre')
                    ->label('Año')
                    ->sortable(),
                TextColumn::make('grupo.periodo.nombre')
                    ->label('Período')
                    ->sortable(),
                TextColumn::make('grupo.cupo_maximo')
                    ->label('Cupo')
                    ->numeric(),
                TextColumn::make('grupo.estado.nombre')
                    ->label('Estado')
                    ->badge(),
                TextColumn::make('rol')
                    ->label('Mi rol')
                    ->badge(),
            ])
            ->defaultSort('grupo.curso.nombre');
    }
}
