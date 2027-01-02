<?php

namespace App\Filament\Resources\JenisRekenings\Pages;

use App\Filament\Resources\JenisRekenings\JenisRekeningResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJenisRekenings extends ListRecords
{
    protected static string $resource = JenisRekeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
