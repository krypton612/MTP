<?php

namespace App\Filament\Resources\CursoPlans;

use App\Filament\Resources\CursoPlans\Pages\CreateCursoPlan;
use App\Filament\Resources\CursoPlans\Pages\EditCursoPlan;
use App\Filament\Resources\CursoPlans\Pages\ListCursoPlans;
use App\Filament\Resources\CursoPlans\Schemas\CursoPlanForm;
use App\Filament\Resources\CursoPlans\Tables\CursoPlansTable;
use App\Filament\Clusters\Academico\AcademicoCluster;
use App\Models\CursoPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CursoPlanResource extends Resource
{
    protected static ?string $model = CursoPlan::class;

    protected static ?string $cluster = AcademicoCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocumentList;

    public static function form(Schema $schema): Schema
    {
        return CursoPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CursoPlansTable::configure($table);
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
            'index' => ListCursoPlans::route('/'),
            'create' => CreateCursoPlan::route('/create'),
            'edit' => EditCursoPlan::route('/{record}/edit'),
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
