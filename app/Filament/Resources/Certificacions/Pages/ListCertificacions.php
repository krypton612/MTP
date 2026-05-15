<?php

namespace App\Filament\Resources\Certificacions\Pages;

use App\Filament\Resources\Certificacions\CertificacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCertificacions extends ListRecords
{
    protected static string $resource = CertificacionResource::class;

    protected ?string $subheading = 'Certificados emitidos a estudiantes';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
