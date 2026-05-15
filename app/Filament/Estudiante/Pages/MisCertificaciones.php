<?php

namespace App\Filament\Estudiante\Pages;

use App\Models\Certificacion;
use App\Models\Estudiante;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MisCertificaciones extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.estudiante.pages.mis-certificaciones';

    protected static ?string $navigationLabel = 'Mis Certificaciones';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::CheckBadge;

    public function table(Table $table): Table
    {
        $estudiante = Estudiante::where('persona_id', auth()->user()?->persona_id)->first();

        return $table
            ->query(
                Certificacion::query()
                    ->with(['curso'])
                    ->when(
                        $estudiante,
                        fn (Builder $query) => $query->where('estudiante_id', $estudiante->id),
                        fn (Builder $query) => $query->whereRaw('1 = 0'),
                    )
            )
            ->columns([
                TextColumn::make('curso.nombre')
                    ->label('Curso')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('fecha_emision')
                    ->label('Emitido el')
                    ->date()
                    ->sortable(),
                TextColumn::make('url_documento')
                    ->label('Documento')
                    ->url(fn ($record) => $record->url_documento)
                    ->openUrlInNewTab()
                    ->limit(40)
                    ->toggleable(),
            ])
            ->defaultSort('fecha_emision', 'desc');
    }
}
