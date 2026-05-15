<?php

namespace App\Filament\Resources\PeriodosEvaluacions;

use App\Filament\Resources\PeriodosEvaluacions\Pages\CreatePeriodosEvaluacion;
use App\Filament\Resources\PeriodosEvaluacions\Pages\EditPeriodosEvaluacion;
use App\Filament\Resources\PeriodosEvaluacions\Pages\ListPeriodosEvaluacions;
use App\Filament\Resources\PeriodosEvaluacions\Schemas\PeriodosEvaluacionForm;
use App\Filament\Resources\PeriodosEvaluacions\Tables\PeriodosEvaluacionsTable;
use App\Filament\Clusters\Academico\AcademicoCluster;
use App\Models\PeriodosEvaluacion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PeriodosEvaluacionResource extends Resource
{
    protected static ?string $model = PeriodosEvaluacion::class;

    protected static ?string $cluster = AcademicoCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ChartBar;

    public static function form(Schema $schema): Schema
    {
        return PeriodosEvaluacionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeriodosEvaluacionsTable::configure($table);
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
            'index' => ListPeriodosEvaluacions::route('/'),
            'create' => CreatePeriodosEvaluacion::route('/create'),
            'edit' => EditPeriodosEvaluacion::route('/{record}/edit'),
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
