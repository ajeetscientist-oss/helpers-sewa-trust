<?php

namespace App\Filament\Resources\TreeDriveResource\Pages;

use App\Filament\Resources\TreeDriveResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTreeDrives extends ListRecords
{
    protected static string $resource = TreeDriveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
