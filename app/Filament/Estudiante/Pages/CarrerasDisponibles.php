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

    protected static string|\UnitEnum|null $navigationGroup = 'Información';

    protected static ?int $navigationSort = 1;

    protected ?string $heading = 'Carreras Disponibles';

    protected ?string $subheading = 'Programas académicos ofrecidos por el MTP';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Carrera::query()
                    ->withCount('cursos')
            )
            ->columns([
                TextColumn::make('nombre')
                    ->label('Carrera')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->limit(100)
                    ->wrap()
                    ->placeholder('Sin descripción'),

                TextColumn::make('duracion_anios')
                    ->label('Duración')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state): string => "{$state} " . ($state == 1 ? 'año' : 'años'))
                    ->alignCenter(),

                TextColumn::make('cursos_count')
                    ->label('Cursos')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn ($state): string => "{$state} " . ($state == 1 ? 'curso' : 'cursos'))
                    ->alignCenter()
                    ->sortable(),
            ])
            ->defaultSort('nombre')
            ->paginated(false)
            ->striped()
            ->emptyStateIcon('heroicon-o-academic-cap')
            ->emptyStateHeading('Sin carreras disponibles')
            ->emptyStateDescription('Aún no hay carreras registradas en el sistema.');
    }
}
