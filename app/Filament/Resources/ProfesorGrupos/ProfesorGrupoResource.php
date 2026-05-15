<?php

namespace App\Filament\Resources\ProfesorGrupos;

use App\Filament\Resources\ProfesorGrupos\Pages\CreateProfesorGrupo;
use App\Filament\Resources\ProfesorGrupos\Pages\EditProfesorGrupo;
use App\Filament\Resources\ProfesorGrupos\Pages\ListProfesorGrupos;
use App\Filament\Resources\ProfesorGrupos\Schemas\ProfesorGrupoForm;
use App\Filament\Resources\ProfesorGrupos\Tables\ProfesorGruposTable;
use App\Filament\Clusters\Gestion\GestionCluster;
use App\Models\ProfesorGrupo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProfesorGrupoResource extends Resource
{
    protected static ?string $model = ProfesorGrupo::class;

    protected static ?string $cluster = GestionCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Users;

    public static function form(Schema $schema): Schema
    {
        return ProfesorGrupoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfesorGruposTable::configure($table);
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
            'index' => ListProfesorGrupos::route('/'),
            'create' => CreateProfesorGrupo::route('/create'),
            'edit' => EditProfesorGrupo::route('/{record}/edit'),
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
