<?php

namespace App\Filament\Resources\Profesors;

use App\Filament\Resources\Profesors\Pages\CreateProfesor;
use App\Filament\Resources\Profesors\Pages\EditProfesor;
use App\Filament\Resources\Profesors\Pages\ListProfesors;
use App\Filament\Resources\Profesors\Schemas\ProfesorForm;
use App\Filament\Resources\Profesors\Tables\ProfesorsTable;
use App\Filament\Resources\Profesors\RelationManagers\ProfesorGruposRelationManager;
use App\Filament\Clusters\Personal\PersonalCluster;
use App\Models\Profesor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProfesorResource extends Resource
{
    protected static ?string $model = Profesor::class;

    protected static ?string $cluster = PersonalCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserCircle;

    public static function getGloballySearchableAttributes(): array
    {
        return ['titulo', 'especialidad', 'persona.nombre', 'persona.apellido', 'persona.ci'];
    }

    public static function form(Schema $schema): Schema
    {
        return ProfesorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfesorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ProfesorGruposRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProfesors::route('/'),
            'create' => CreateProfesor::route('/create'),
            'edit' => EditProfesor::route('/{record}/edit'),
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
