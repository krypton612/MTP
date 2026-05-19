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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MisInscripciones extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.estudiante.pages.mis-inscripciones';

    protected static ?string $navigationLabel = 'Mis Inscripciones';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocument;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocument;

    protected static string|\UnitEnum|null $navigationGroup = 'Mi Académico';

    protected static ?int $navigationSort = 1;

    protected ?string $heading = 'Mis Inscripciones';

    public static function getNavigationBadge(): ?string
    {
        $personaId = auth()->user()?->persona_id;
        if (! $personaId) {
            return null;
        }
        $estudiante = \App\Models\Estudiante::where('persona_id', $personaId)->first();
        if (! $estudiante) {
            return null;
        }
        $count = \App\Models\InscripcionProduccion::where('estudiante_id', $estudiante->id)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }

    protected ?string $subheading = 'Cursos en los que estás inscrito por año académico';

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
                    ->sortable()
                    ->weight('semibold')
                    ->wrap(),

                TextColumn::make('grupo.nombre')
                    ->label('Grupo')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('anio_estudio')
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
                    } : 'gray'),

                TextColumn::make('grupo.anio.nombre')
                    ->label('Año académico')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('grupo.periodo.nombre')
                    ->label('Período')
                    ->sortable(),

                TextColumn::make('fecha_inscripcion')
                    ->label('Inscrito el')
                    ->date('d/m/Y')
                    ->sortable()
                    ->icon('heroicon-m-calendar-days'),

                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Activo', 'Aprobado', 'Inscrito' => 'success',
                        'Inactivo', 'Retirado'           => 'danger',
                        'Pendiente'                      => 'warning',
                        default                          => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('anio_estudio')
                    ->label('Año de estudio')
                    ->options([
                        1 => 'Primer Año',
                        2 => 'Segundo Año',
                        3 => 'Tercer Año',
                    ]),
            ])
            ->defaultSort('fecha_inscripcion', 'desc')
            ->striped()
            ->emptyStateIcon('heroicon-o-clipboard-document')
            ->emptyStateHeading('Sin inscripciones')
            ->emptyStateDescription('Aún no tienes inscripciones activas. Solicita tu inscripción al administrador.');
    }
}
