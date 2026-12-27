<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_transaksi')
                    ->required(),
                TextInput::make('rekening_id')
                    ->required()
                    ->numeric(),
                TextInput::make('rekening_tujuan_id')
                    ->numeric(),
                TextInput::make('teller_id')
                    ->tel()
                    ->numeric(),
                Select::make('jenis')
                    ->options(['setor' => 'Setor', 'tarik' => 'Tarik', 'transfer' => 'Transfer'])
                    ->required(),
                TextInput::make('jumlah')
                    ->required()
                    ->numeric(),
                TextInput::make('saldo_setelah')
                    ->tel()
                    ->required()
                    ->numeric(),
                DateTimePicker::make('waktu')
                    ->required(),
                Select::make('status')
                    ->options(['berhasil' => 'Berhasil', 'gagal' => 'Gagal'])
                    ->required(),
                TextInput::make('keterangan'),
            ]);
    }
}
