<?php

namespace App\Filament\Estudiante\Pages;

use App\Models\Carrera;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class CarrerasDisponibles extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.estudiante.pages.carreras-disponibles';

    protected static ?string $navigationLabel = 'Carreras Disponibles';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::AcademicCap;

    protected static ?int $navigationSort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(Carrera::query())
            ->columns([
                TextColumn::make('nombre')
                    ->label('Carrera')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->limit(80)
                    ->wrap(),
                TextColumn::make('duracion_anios')
                    ->label('Años de estudio')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state): string => "{$state} años"),
            ])
            ->defaultSort('nombre')
            ->paginated(false);
    }
}
