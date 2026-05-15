<?php

namespace App\Filament\Resources\Anios;

use App\Filament\Resources\Anios\Pages\CreateAnio;
use App\Filament\Resources\Anios\Pages\EditAnio;
use App\Filament\Resources\Anios\Pages\ListAnios;
use App\Filament\Resources\Anios\Schemas\AnioForm;
use App\Filament\Resources\Anios\Tables\AniosTable;
use App\Filament\Resources\Anios\RelationManagers\PeriodosRelationManager;
use App\Filament\Clusters\Administracion\AdministracionCluster;
use App\Models\Anio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnioResource extends Resource
{
    protected static ?string $model = Anio::class;

    protected static ?string $cluster = AdministracionCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::CalendarDays;

    public static function form(Schema $schema): Schema
    {
        return AnioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AniosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PeriodosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnios::route('/'),
            'create' => CreateAnio::route('/create'),
            'edit' => EditAnio::route('/{record}/edit'),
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
