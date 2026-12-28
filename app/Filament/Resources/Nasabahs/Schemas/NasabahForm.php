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
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(100),

                TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->length(16)
                    ->unique(ignoreRecord: true),

                Textarea::make('alamat')
                    ->label('Alamat')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('no_hp')
                    ->label('Nomor HP')
                    ->required()
                    ->maxLength(20),

                DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->required()
                    ->native(false),

                DatePicker::make('tanggal_daftar')
                    ->label('Tanggal Daftar')
                    ->required()
                    ->native(false),
            ]);
    }
}
