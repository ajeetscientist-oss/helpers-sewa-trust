<?php

namespace App\Filament\Resources\TreeDriveResource\Pages;

use App\Filament\Resources\TreeDriveResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTreeDrive extends EditRecord
{
    protected static string $resource = TreeDriveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
