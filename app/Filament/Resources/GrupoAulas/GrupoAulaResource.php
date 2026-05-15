<?php

namespace App\Filament\Resources\GrupoAulas;

use App\Filament\Resources\GrupoAulas\Pages\CreateGrupoAula;
use App\Filament\Resources\GrupoAulas\Pages\EditGrupoAula;
use App\Filament\Resources\GrupoAulas\Pages\ListGrupoAulas;
use App\Filament\Resources\GrupoAulas\Schemas\GrupoAulaForm;
use App\Filament\Resources\GrupoAulas\Tables\GrupoAulasTable;
use App\Filament\Clusters\Academico\AcademicoCluster;
use App\Models\GrupoAula;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GrupoAulaResource extends Resource
{
    protected static ?string $model = GrupoAula::class;

    protected static ?string $cluster = AcademicoCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::MapPin;

    public static function form(Schema $schema): Schema
    {
        return GrupoAulaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GrupoAulasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGrupoAulas::route('/'),
            'create' => CreateGrupoAula::route('/create'),
            'edit' => EditGrupoAula::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
