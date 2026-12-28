<?php

namespace App\Filament\Resources\Nasabahs\Pages;

use App\Filament\Resources\Nasabahs\NasabahResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNasabah extends ViewRecord
{
    protected static string $resource = NasabahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali ke Daftar Nasabah')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(NasabahResource::getUrl('index')),

            EditAction::make()
                ->label('Edit Nasabah'),
        ];
    }
}
