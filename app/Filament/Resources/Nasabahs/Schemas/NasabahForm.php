<?php

namespace App\Filament\Resources\Nasabahs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class NasabahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('nik')
                    ->required(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('no_hp')
                    ->required(),
                DatePicker::make('tanggal_lahir')
                    ->required(),
                DatePicker::make('tanggal_daftar')
                    ->required(),
            ]);
    }
}
