<?php
namespace App\Filament\Resources\JenisRekenings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JenisRekeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Jenis Rekening')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->placeholder('Contoh: TabunganKu'),

                TextInput::make('setoran_awal_min')
                    ->label('Minimal Setoran Awal')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->default(0),

                TextInput::make('saldo_min')
                    ->label('Minimal Saldo Mengendap')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->default(0),

                TextInput::make('biaya_admin_bulanan')
                    ->label('Biaya Administrasi Bulanan')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->default(0),
            ]);
    }
}