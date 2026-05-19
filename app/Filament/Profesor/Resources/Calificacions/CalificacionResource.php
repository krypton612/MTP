<?php

namespace App\Filament\Profesor\Resources\Calificacions;

use App\Filament\Profesor\Resources\Calificacions\Pages\CreateCalificacion;
use App\Filament\Profesor\Resources\Calificacions\Pages\EditCalificacion;
use App\Filament\Profesor\Resources\Calificacions\Pages\ListCalificacions;
use App\Filament\Profesor\Resources\Calificacions\Schemas\CalificacionForm;
use App\Filament\Profesor\Resources\Calificacions\Tables\CalificacionsTable;
use App\Models\Calificacion;
use App\Models\InscripcionProduccion;
use App\Models\Profesor;
use App\Models\ProfesorGrupo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CalificacionResource extends Resource
{
    protected static ?string $model = Calificacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Star;

    protected static ?string $navigationLabel = 'Calificaciones';

    protected static string|\UnitEnum|null $navigationGroup = 'Docencia';

    protected static ?int $navigationSort = 2;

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
        $grupoIds = ProfesorGrupo::where('profesor_id', $profesor->id)->pluck('grupo_id');
        $inscripcionIds = InscripcionProduccion::whereIn('grupo_id', $grupoIds)->pluck('id');
        $count = Calificacion::whereIn('inscripcion_id', $inscripcionIds)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return CalificacionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CalificacionsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $profesor = $user?->persona_id
            ? Profesor::where('persona_id', $user->persona_id)->first()
            : null;

        if (!$profesor) {
            return parent::getEloquentQuery()
                ->withoutGlobalScopes([SoftDeletingScope::class])
                ->whereRaw('1 = 0');
        }

        $grupoIds = ProfesorGrupo::where('profesor_id', $profesor->id)->pluck('grupo_id');
        $inscripcionIds = InscripcionProduccion::whereIn('grupo_id', $grupoIds)->pluck('id');

        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class])
            ->whereIn('inscripcion_id', $inscripcionIds);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCalificacions::route('/'),
            'create' => CreateCalificacion::route('/create'),
            'edit' => EditCalificacion::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
