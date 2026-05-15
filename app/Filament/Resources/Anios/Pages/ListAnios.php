<?php

namespace App\Filament\Resources\Anios\Pages;

use App\Filament\Resources\Anios\AnioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAnios extends ListRecords
{
    protected static string $resource = AnioResource::class;

    protected ?string $subheading = 'Años académicos del sistema';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
