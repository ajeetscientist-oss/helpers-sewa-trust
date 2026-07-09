<?php

namespace App\Filament\Resources\PlantedTreeResource\Pages;

use App\Filament\Resources\PlantedTreeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlantedTree extends EditRecord
{
    protected static string $resource = PlantedTreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
