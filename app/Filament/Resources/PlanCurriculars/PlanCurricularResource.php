<?php

namespace App\Filament\Resources\PlanCurriculars;

use App\Filament\Resources\PlanCurriculars\Pages\CreatePlanCurricular;
use App\Filament\Resources\PlanCurriculars\Pages\EditPlanCurricular;
use App\Filament\Resources\PlanCurriculars\Pages\ListPlanCurriculars;
use App\Filament\Resources\PlanCurriculars\Schemas\PlanCurricularForm;
use App\Filament\Resources\PlanCurriculars\Tables\PlanCurricularsTable;
use App\Filament\Resources\PlanCurriculars\RelationManagers\CursoPlanesRelationManager;
use App\Filament\Clusters\Academico\AcademicoCluster;
use App\Models\PlanCurricular;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlanCurricularResource extends Resource
{
    protected static ?string $model = PlanCurricular::class;

    protected static ?string $cluster = AcademicoCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ListBullet;

    public static function form(Schema $schema): Schema
    {
        return PlanCurricularForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlanCurricularsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CursoPlanesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPlanCurriculars::route('/'),
            'create' => CreatePlanCurricular::route('/create'),
            'edit' => EditPlanCurricular::route('/{record}/edit'),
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
