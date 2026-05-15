<?php

namespace App\Filament\Resources\InscripcionProduccions;

use App\Filament\Resources\InscripcionProduccions\Pages\CreateInscripcionProduccion;
use App\Filament\Resources\InscripcionProduccions\Pages\EditInscripcionProduccion;
use App\Filament\Resources\InscripcionProduccions\Pages\ListInscripcionProduccions;
use App\Filament\Resources\InscripcionProduccions\Schemas\InscripcionProduccionForm;
use App\Filament\Resources\InscripcionProduccions\Tables\InscripcionProduccionsTable;
use App\Filament\Resources\InscripcionProduccions\RelationManagers\CalificacionesRelationManager;
use App\Filament\Clusters\Gestion\GestionCluster;
use App\Models\InscripcionProduccion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InscripcionProduccionResource extends Resource
{
    protected static ?string $model = InscripcionProduccion::class;

    protected static ?string $cluster = GestionCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocument;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocument;

    public static function form(Schema $schema): Schema
    {
        return InscripcionProduccionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InscripcionProduccionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CalificacionesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInscripcionProduccions::route('/'),
            'create' => CreateInscripcionProduccion::route('/create'),
            'edit' => EditInscripcionProduccion::route('/{record}/edit'),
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
