<?php

namespace App\Filament\Resources\BloodCampResource\Pages;

use App\Filament\Resources\BloodCampResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBloodCamps extends ListRecords
{
    protected static string $resource = BloodCampResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
