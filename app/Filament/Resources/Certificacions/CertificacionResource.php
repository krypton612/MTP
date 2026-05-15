<?php

namespace App\Filament\Resources\Certificacions;

use App\Filament\Resources\Certificacions\Pages\CreateCertificacion;
use App\Filament\Resources\Certificacions\Pages\EditCertificacion;
use App\Filament\Resources\Certificacions\Pages\ListCertificacions;
use App\Filament\Resources\Certificacions\Schemas\CertificacionForm;
use App\Filament\Resources\Certificacions\Tables\CertificacionsTable;
use App\Filament\Clusters\Gestion\GestionCluster;
use App\Models\Certificacion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CertificacionResource extends Resource
{
    protected static ?string $model = Certificacion::class;

    protected static ?string $cluster = GestionCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::CheckBadge;

    public static function form(Schema $schema): Schema
    {
        return CertificacionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CertificacionsTable::configure($table);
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
            'index' => ListCertificacions::route('/'),
            'create' => CreateCertificacion::route('/create'),
            'edit' => EditCertificacion::route('/{record}/edit'),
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
