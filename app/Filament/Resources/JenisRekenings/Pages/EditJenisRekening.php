<?php

namespace App\Filament\Resources\JenisRekenings\Pages;

use App\Filament\Resources\JenisRekenings\JenisRekeningResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJenisRekening extends EditRecord
{
    protected static string $resource = JenisRekeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
