<?php

namespace App\Filament\Resources\Nasabahs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NasabahInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama'),
                TextEntry::make('nik'),
                TextEntry::make('alamat')
                    ->columnSpanFull(),
                TextEntry::make('no_hp'),
                TextEntry::make('tanggal_lahir')
                    ->date(),
                TextEntry::make('tanggal_daftar')
                    ->date(),
            ]);
    }
}
