<?php

namespace App\Filament\Profesor\Pages;

use App\Models\Profesor;
use App\Models\ProfesorGrupo;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MisGrupos extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.profesor.pages.mis-grupos';

    protected static ?string $navigationLabel = 'Mis Grupos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Docencia';

    protected static ?int $navigationSort = 1;

    protected ?string $heading = 'Mis Grupos';

    public static function getNavigationBadge(): ?string
    {
        $user = auth()->user();
        if (! $user?->persona_id) {
            return null;
        }
        $profesor = Profesor::where('persona_id', $user->persona_id)->first();
        if (! $profesor) {
            return null;
        }
        $count = ProfesorGrupo::where('profesor_id', $profesor->id)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'success';
    }

    protected ?string $subheading = 'Grupos en los que participas como docente este período';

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
                    ->sortable()
                    ->weight('semibold')
                    ->wrap(),

                TextColumn::make('grupo.nombre')
                    ->label('Grupo')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('grupo.anio.nombre')
                    ->label('Año académico')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('grupo.periodo.nombre')
                    ->label('Período')
                    ->sortable(),

                TextColumn::make('grupo.cupo_maximo')
                    ->label('Cupo')
                    ->numeric()
                    ->alignCenter()
                    ->badge()
                    ->color('info'),

                TextColumn::make('grupo.estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Activo'    => 'success',
                        'Inactivo'  => 'danger',
                        'Cerrado'   => 'gray',
                        default     => 'warning',
                    }),

                TextColumn::make('rol')
                    ->label('Mi rol')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'titular'   => 'success',
                        'auxiliar'  => 'info',
                        default     => 'gray',
                    }),
            ])
            ->groups([
                Group::make('grupo.curso.nombre')
                    ->label('Curso')
                    ->collapsible(),
            ])
            ->defaultSort('grupo.curso.nombre')
            ->striped()
            ->emptyStateIcon('heroicon-o-user-group')
            ->emptyStateHeading('Sin grupos asignados')
            ->emptyStateDescription('Aún no tienes grupos asignados. El administrador debe vincularte a un grupo.');
    }
}
