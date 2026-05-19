<?php

namespace App\Filament\Estudiante\Pages;

use App\Models\Anio;
use App\Models\Carrera;
use App\Models\Estado;
use App\Models\Preinscripcion;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MiPreinscripcion extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.estudiante.pages.mi-preinscripcion';

    protected static ?string $navigationLabel = 'Mi Preinscripción';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocumentCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'Información';

    protected static ?int $navigationSort = 2;

    protected ?string $heading = 'Mi Preinscripción';

    public static function getNavigationBadge(): ?string
    {
        $personaId = auth()->user()?->persona_id;
        if (! $personaId) {
            return null;
        }
        $pendientes = \App\Models\Preinscripcion::where('persona_id', $personaId)
            ->whereHas('estado', fn ($q) => $q->where('nombre', 'Pendiente'))
            ->count();
        return $pendientes > 0 ? (string) $pendientes : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Solicitudes pendientes de revisión';
    }

    protected ?string $subheading = 'Solicitudes de ingreso enviadas al MTP';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preinscribirse')
                ->label('Solicitar preinscripción')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->modalHeading('Nueva solicitud de preinscripción')
                ->form([
                    Select::make('carrera_id')
                        ->label('Carrera')
                        ->options(Carrera::orderBy('nombre')->pluck('nombre', 'id'))
                        ->required()
                        ->native(false)
                        ->searchable(),
                    Select::make('anio_estudio')
                        ->label('Año de estudio')
                        ->options([
                            1 => 'Primer Año',
                            2 => 'Segundo Año',
                            3 => 'Tercer Año',
                        ])
                        ->required()
                        ->native(false),
                    TextInput::make('colegio_origen')
                        ->label('Colegio de origen')
                        ->default(static function (): ?string {
                            $personaId = auth()->user()?->persona_id;
                            if (! $personaId) {
                                return null;
                            }
                            return \App\Models\Estudiante::where('persona_id', $personaId)
                                ->value('colegio_origen');
                        })
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Sin colegio registrado'),
                    DatePicker::make('fecha_solicitud')
                        ->label('Fecha de solicitud')
                        ->default(now())
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->native(false),
                ])
                ->action(function (array $data): void {
                    $personaId = auth()->user()?->persona_id;

                    if (! $personaId) {
                        Notification::make()
                            ->title('Sin perfil asociado')
                            ->body('Tu cuenta no tiene una persona vinculada. Contacta al administrador.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $anioActivo = Anio::where('activo', true)->latest('fecha_inicio')->first();

                    if (! $anioActivo) {
                        Notification::make()
                            ->title('Sin año académico activo')
                            ->body('No hay un año académico activo. Contacta al administrador.')
                            ->warning()
                            ->send();
                        return;
                    }

                    $estado = Estado::where('nombre', 'Pendiente')
                        ->where('tipo', 'preinscripcion')
                        ->first();

                    Preinscripcion::create([
                        'persona_id'      => $personaId,
                        'carrera_id'      => $data['carrera_id'],
                        'anio_id'         => $anioActivo->id,
                        'anio_estudio'    => $data['anio_estudio'],
                        'fecha_solicitud' => $data['fecha_solicitud'],
                        'estado_id'       => $estado?->id,
                    ]);

                    Notification::make()
                        ->title('Solicitud enviada')
                        ->body('Tu preinscripción está pendiente de revisión por el MTP.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        $personaId = auth()->user()?->persona_id;

        return $table
            ->query(
                Preinscripcion::query()
                    ->with(['carrera', 'estado', 'anio'])
                    ->when(
                        $personaId,
                        fn (Builder $query) => $query->where('persona_id', $personaId),
                        fn (Builder $query) => $query->whereRaw('1 = 0'),
                    )
            )
            ->columns([
                TextColumn::make('carrera.nombre')
                    ->label('Carrera')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->wrap(),

                TextColumn::make('anio_estudio')
                    ->label('Año de estudio')
                    ->formatStateUsing(fn ($state): string => filled($state) ? match ((int) $state) {
                        1 => 'Primer Año',
                        2 => 'Segundo Año',
                        3 => 'Tercer Año',
                        default => "Año {$state}",
                    } : '—')
                    ->badge()
                    ->color(fn ($state): string => filled($state) ? match ((int) $state) {
                        1 => 'info',
                        2 => 'warning',
                        3 => 'success',
                        default => 'gray',
                    } : 'gray'),

                TextColumn::make('anio.nombre')
                    ->label('Año académico')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('fecha_solicitud')
                    ->label('Solicitud')
                    ->date('d/m/Y')
                    ->sortable()
                    ->icon('heroicon-m-calendar-days'),

                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Aprobado'  => 'success',
                        'Rechazado' => 'danger',
                        'Pendiente' => 'warning',
                        default     => 'gray',
                    }),

                TextColumn::make('colegio_origen')
                    ->label('Colegio de origen')
                    ->limit(40)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->emptyStateIcon('heroicon-o-clipboard-document-check')
            ->emptyStateHeading('Sin solicitudes')
            ->emptyStateDescription('Aún no has enviado ninguna solicitud de preinscripción.');
    }
}
