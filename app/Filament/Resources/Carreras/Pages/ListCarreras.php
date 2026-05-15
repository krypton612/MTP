<?php

namespace App\Filament\Resources\Carreras\Pages;

use App\Filament\Resources\Carreras\CarreraResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarreras extends ListRecords
{
    protected static string $resource = CarreraResource::class;

    protected ?string $subheading = 'Programas académicos ofrecidos por el colegio';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
