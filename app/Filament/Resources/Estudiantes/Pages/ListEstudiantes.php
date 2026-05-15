<?php

namespace App\Filament\Resources\Estudiantes\Pages;

use App\Filament\Resources\Estudiantes\EstudianteResource;
use App\Filament\Support\CredencialesGenerator;
use App\Models\Estudiante;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListEstudiantes extends ListRecords
{
    protected static string $resource = EstudianteResource::class;

    protected ?string $subheading = 'Alumnos matriculados en el sistema';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generarCredenciales')
                ->label('Generar credenciales')
                ->icon('heroicon-o-key')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Generar credenciales para estudiantes')
                ->modalDescription('Se crearán usuarios con rol Estudiante para todos los estudiantes que tengan email y aún no tengan cuenta. Se descargará un CSV con los accesos generados.')
                ->modalSubmitActionLabel('Generar y descargar CSV')
                ->action(function (): ?StreamedResponse {
                    $estudiantes = Estudiante::with('persona')
                        ->whereHas('persona', fn ($q) => $q->whereNotNull('email')->where('email', '!=', ''))
                        ->get();

                    $resultado = CredencialesGenerator::paraEstudiantes($estudiantes);

                    if ($resultado['generados'] === 0) {
                        $body = $resultado['ya_registrados'] > 0
                            ? "Los {$resultado['ya_registrados']} estudiante(s) con email ya tienen usuario registrado."
                            : 'No hay estudiantes con email registrado para generar credenciales.';

                        Notification::make()
                            ->title('Sin credenciales nuevas')
                            ->body($body)
                            ->warning()
                            ->send();

                        return null;
                    }

                    if ($resultado['ya_registrados'] > 0) {
                        Notification::make()
                            ->title("{$resultado['generados']} credencial(es) generada(s)")
                            ->body("{$resultado['ya_registrados']} estudiante(s) omitido(s) porque ya tienen usuario.")
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title("{$resultado['generados']} credencial(es) generada(s)")
                            ->success()
                            ->send();
                    }

                    return $resultado['response'];
                }),
            CreateAction::make(),
        ];
    }
}
