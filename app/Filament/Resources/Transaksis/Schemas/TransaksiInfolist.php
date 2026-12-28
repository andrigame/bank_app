<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TransaksiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_transaksi'),
                TextEntry::make('rekening_id')
                    ->numeric(),
                TextEntry::make('rekening_tujuan_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('teller_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('jenis')
                    ->badge(),
                TextEntry::make('jumlah')
                    ->numeric(),
                TextEntry::make('saldo_setelah')
                    ->numeric(),
                TextEntry::make('waktu')
                    ->dateTime(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('keterangan')
                    ->placeholder('-'),
            ]);
    }
}
