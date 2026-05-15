<?php

namespace App\Filament\Resources\Profesors\Pages;

use App\Filament\Resources\Profesors\ProfesorResource;
use App\Filament\Support\CredencialesGenerator;
use App\Models\Profesor;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListProfesors extends ListRecords
{
    protected static string $resource = ProfesorResource::class;

    protected ?string $subheading = 'Docentes registrados en el sistema';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generarCredenciales')
                ->label('Generar credenciales')
                ->icon('heroicon-o-key')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Generar credenciales para docentes')
                ->modalDescription('Se crearán usuarios con rol Profesor para todos los docentes que tengan email y aún no tengan cuenta. Se descargará un CSV con los accesos generados.')
                ->modalSubmitActionLabel('Generar y descargar CSV')
                ->action(function (): ?StreamedResponse {
                    $profesores = Profesor::with('persona')
                        ->whereHas('persona', fn ($q) => $q->whereNotNull('email')->where('email', '!=', ''))
                        ->get();

                    $resultado = CredencialesGenerator::paraProfesores($profesores);

                    if ($resultado['generados'] === 0) {
                        $body = $resultado['ya_registrados'] > 0
                            ? "Los {$resultado['ya_registrados']} docente(s) con email ya tienen usuario registrado."
                            : 'No hay docentes con email registrado para generar credenciales.';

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
                            ->body("{$resultado['ya_registrados']} docente(s) omitido(s) porque ya tienen usuario.")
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
