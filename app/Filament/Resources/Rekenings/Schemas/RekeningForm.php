<?php

namespace App\Filament\Resources\Rekenings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RekeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_rekening')
                    ->required(),
                TextInput::make('nasabah_id')
                    ->required()
                    ->numeric(),
                TextInput::make('jenis_rekening_id')
                    ->required()
                    ->numeric(),
                TextInput::make('cabang_id')
                    ->required()
                    ->numeric(),
                TextInput::make('saldo')
                    ->required()
                    ->numeric(),
                DatePicker::make('tanggal_buka')
                    ->required(),
                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'dibekukan' => 'Dibekukan', 'ditutup' => 'Ditutup'])
                    ->required(),
            ]);
    }
}
