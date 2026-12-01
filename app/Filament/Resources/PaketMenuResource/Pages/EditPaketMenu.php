<?php

namespace App\Filament\Resources\PaketMenuResource\Pages;

use App\Filament\Resources\PaketMenuResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPaketMenu extends EditRecord
{
    protected static string $resource = PaketMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
