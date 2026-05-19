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

    protected static string|\UnitEnum|null $navigationGroup = 'Mi Académico';

    protected static ?int $navigationSort = 3;

    protected ?string $heading = 'Mis Certificaciones';

    public static function getNavigationBadge(): ?string
    {
        $personaId = auth()->user()?->persona_id;
        if (! $personaId) {
            return null;
        }
        $estudiante = \App\Models\Estudiante::where('persona_id', $personaId)->first();
        if (! $estudiante) {
            return null;
        }
        $count = \App\Models\Certificacion::where('estudiante_id', $estudiante->id)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'success';
    }

    protected ?string $subheading = 'Certificados obtenidos al completar cursos';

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
                    ->sortable()
                    ->weight('semibold')
                    ->wrap(),

                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->badge()
                    ->color('success')
                    ->copyable()
                    ->copyMessage('Código copiado'),

                TextColumn::make('fecha_emision')
                    ->label('Emitido el')
                    ->date('d/m/Y')
                    ->sortable()
                    ->icon('heroicon-m-calendar-days'),

                TextColumn::make('url_documento')
                    ->label('Documento')
                    ->url(fn ($record) => $record->url_documento)
                    ->openUrlInNewTab()
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->limit(40)
                    ->placeholder('Sin documento')
                    ->toggleable(),
            ])
            ->defaultSort('fecha_emision', 'desc')
            ->striped()
            ->emptyStateIcon('heroicon-o-check-badge')
            ->emptyStateHeading('Sin certificaciones')
            ->emptyStateDescription('Aún no tienes certificaciones. Completa un curso para obtener tu primer certificado.');
    }
}
