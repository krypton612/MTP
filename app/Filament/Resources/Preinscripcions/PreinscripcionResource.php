<?php

namespace App\Filament\Resources\Preinscripcions;

use App\Filament\Resources\Preinscripcions\Pages\CreatePreinscripcion;
use App\Filament\Resources\Preinscripcions\Pages\EditPreinscripcion;
use App\Filament\Resources\Preinscripcions\Pages\ListPreinscripcions;
use App\Filament\Resources\Preinscripcions\Schemas\PreinscripcionForm;
use App\Filament\Resources\Preinscripcions\Tables\PreinscripcionsTable;
use App\Filament\Clusters\Gestion\GestionCluster;
use App\Models\Preinscripcion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PreinscripcionResource extends Resource
{
    protected static ?string $model = Preinscripcion::class;

    protected static ?string $cluster = GestionCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::PencilSquare;

    public static function form(Schema $schema): Schema
    {
        return PreinscripcionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PreinscripcionsTable::configure($table);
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
            'index' => ListPreinscripcions::route('/'),
            'create' => CreatePreinscripcion::route('/create'),
            'edit' => EditPreinscripcion::route('/{record}/edit'),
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
