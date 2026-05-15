<?php

namespace App\Filament\Resources\Periodos;

use App\Filament\Resources\Periodos\Pages\CreatePeriodo;
use App\Filament\Resources\Periodos\Pages\EditPeriodo;
use App\Filament\Resources\Periodos\Pages\ListPeriodos;
use App\Filament\Resources\Periodos\Schemas\PeriodoForm;
use App\Filament\Resources\Periodos\Tables\PeriodosTable;
use App\Filament\Resources\Periodos\RelationManagers\PeriodosEvaluacionRelationManager;
use App\Filament\Resources\Periodos\RelationManagers\GruposRelationManager;
use App\Filament\Clusters\Academico\AcademicoCluster;
use App\Models\Periodo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PeriodoResource extends Resource
{
    protected static ?string $model = Periodo::class;

    protected static ?string $cluster = AcademicoCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Clock;

    public static function form(Schema $schema): Schema
    {
        return PeriodoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeriodosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PeriodosEvaluacionRelationManager::class,
            GruposRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPeriodos::route('/'),
            'create' => CreatePeriodo::route('/create'),
            'edit' => EditPeriodo::route('/{record}/edit'),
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
