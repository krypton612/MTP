<?php

namespace App\Filament\Resources\Preinscripcions\Pages;

use App\Filament\Resources\Preinscripcions\PreinscripcionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPreinscripcion extends EditRecord
{
    protected static string $resource = PreinscripcionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
