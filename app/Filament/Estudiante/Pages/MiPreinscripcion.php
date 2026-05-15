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

    protected static ?int $navigationSort = 2;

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
                    ->badge()
                    ->color('primary'),
                TextColumn::make('anio_estudio')
                    ->label('Año de estudio')
                    ->formatStateUsing(fn ($state): string => match ((int) $state) {
                        1 => 'Primer Año',
                        2 => 'Segundo Año',
                        3 => 'Tercer Año',
                        default => "Año {$state}",
                    }),
                TextColumn::make('colegio_origen')
                    ->label('Colegio de origen')
                    ->limit(40)
                    ->placeholder('—'),
                TextColumn::make('anio.nombre')
                    ->label('Año académico')
                    ->sortable(),
                TextColumn::make('fecha_solicitud')
                    ->label('Solicitud')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Aprobado'  => 'success',
                        'Rechazado' => 'danger',
                        'Pendiente' => 'warning',
                        default     => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
