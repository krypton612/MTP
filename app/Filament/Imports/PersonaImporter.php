<?php

namespace App\Filament\Imports;

use App\Models\Carrera;
use App\Models\Estado;
use App\Models\Estudiante;
use App\Models\Persona;
use App\Models\Profesor;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Number;

class PersonaImporter extends Importer
{
    protected static ?string $model = Persona::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nombre')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('apellido')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('ci')
                ->label('C.I.')
                ->requiredMapping()
                ->rules(['required', 'max:50']),
            ImportColumn::make('genero')
                ->requiredMapping()
                ->rules(['required', 'in:Masculino,Femenino,Otro']),
            ImportColumn::make('email')
                ->rules(['nullable', 'email', 'max:255']),
            ImportColumn::make('fecha_nacimiento')
                ->rules(['nullable', 'date']),
            ImportColumn::make('telefono')
                ->rules(['nullable', 'max:50']),
            ImportColumn::make('direccion')
                ->rules(['nullable', 'max:500']),
        ];
    }

    public static function getOptionsFormComponents(): array
    {
        return [
            ToggleButtons::make('perfil')
                ->label('Crear perfil adicional')
                ->helperText('Se aplica a todas las filas del archivo.')
                ->inline(true)
                ->options([
                    'ninguno'    => 'Sin perfil',
                    'estudiante' => 'Estudiante',
                    'profesor'   => 'Profesor',
                ])
                ->default('ninguno')
                ->live()
                ->required(),

            // ── Opciones de Estudiante ─────────────────────────────────────
            Select::make('carrera_id')
                ->label('Carrera')
                ->options(Carrera::orderBy('nombre')->pluck('nombre', 'id'))
                ->searchable()
                ->required()
                ->helperText('Carrera asignada a todos los estudiantes importados.')
                ->visible(static fn (Get $get): bool => $get('perfil') === 'estudiante'),

            TextInput::make('anio_ingreso')
                ->label('Año de ingreso')
                ->numeric()
                ->default(now()->year)
                ->minValue(2000)
                ->maxValue(2100)
                ->required()
                ->visible(static fn (Get $get): bool => $get('perfil') === 'estudiante'),

            Select::make('estado_estudiante_id')
                ->label('Estado inicial del estudiante')
                ->options(Estado::where('tipo', 'estudiante')->pluck('nombre', 'id'))
                ->required()
                ->default(Estado::where('tipo', 'estudiante')->where('nombre', 'Activo')->value('id'))
                ->visible(static fn (Get $get): bool => $get('perfil') === 'estudiante'),

            // ── Opciones de Profesor ───────────────────────────────────────
            TextInput::make('titulo')
                ->label('Título académico')
                ->placeholder('Ej: Ing. en Sistemas, Lic. en Educación')
                ->maxLength(255)
                ->visible(static fn (Get $get): bool => $get('perfil') === 'profesor'),

            TextInput::make('especialidad')
                ->label('Especialidad')
                ->placeholder('Ej: Matemáticas, Informática')
                ->maxLength(255)
                ->visible(static fn (Get $get): bool => $get('perfil') === 'profesor'),

            Select::make('estado_profesor_id')
                ->label('Estado inicial del docente')
                ->options(Estado::where('tipo', 'profesor')->pluck('nombre', 'id'))
                ->required()
                ->default(Estado::where('tipo', 'profesor')->where('nombre', 'Activo')->value('id'))
                ->visible(static fn (Get $get): bool => $get('perfil') === 'profesor'),
        ];
    }

    public function resolveRecord(): Persona
    {
        return Persona::firstOrNew(['ci' => $this->data['ci']]);
    }

    protected function afterSave(): void
    {
        $perfil = $this->options['perfil'] ?? 'ninguno';

        if ($perfil === 'estudiante') {
            $this->crearEstudiante();
        } elseif ($perfil === 'profesor') {
            $this->crearProfesor();
        }
    }

    private function crearEstudiante(): void
    {
        $persona = $this->record;

        if (! $persona instanceof Persona || ! $persona->exists) {
            return;
        }

        if (Estudiante::where('persona_id', $persona->id)->exists()) {
            return;
        }

        try {
            DB::transaction(function () use ($persona): void {
                $anio = (int) ($this->options['anio_ingreso'] ?? now()->year);
                $codigo = 'EST-' . $anio . '-' . str_pad($persona->id, 4, '0', STR_PAD_LEFT);

                Estudiante::create([
                    'persona_id'   => $persona->id,
                    'carrera_id'   => (int) $this->options['carrera_id'],
                    'codigo'       => $codigo,
                    'anio_ingreso' => $anio,
                    'estado_id'    => (int) $this->options['estado_estudiante_id'],
                ]);
            });
        } catch (\Throwable $exception) {
            Log::error('PersonaImporter: error al crear estudiante', [
                'ci'         => $this->data['ci'] ?? null,
                'persona_id' => $persona->id,
                'error'      => $exception->getMessage(),
            ]);
        }
    }

    private function crearProfesor(): void
    {
        $persona = $this->record;

        if (! $persona instanceof Persona || ! $persona->exists) {
            return;
        }

        if (Profesor::where('persona_id', $persona->id)->exists()) {
            return;
        }

        try {
            DB::transaction(function () use ($persona): void {
                Profesor::create([
                    'persona_id'  => $persona->id,
                    'titulo'      => $this->options['titulo'] ?? null,
                    'especialidad' => $this->options['especialidad'] ?? null,
                    'estado_id'   => (int) $this->options['estado_profesor_id'],
                ]);
            });
        } catch (\Throwable $exception) {
            Log::error('PersonaImporter: error al crear profesor', [
                'ci'         => $this->data['ci'] ?? null,
                'persona_id' => $persona->id,
                'error'      => $exception->getMessage(),
            ]);
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Importación de personas completada: ' . Number::format($import->successful_rows) . ' ' . str('fila')->plural($import->successful_rows) . ' importadas.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('fila')->plural($failedRowsCount) . ' fallaron.';
        }

        return $body;
    }
}
