<?php
namespace App\Filament\Resources\JenisRekenings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JenisRekeningsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Jenis Rekening')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('setoran_awal_min')
                    ->label('Setoran Awal Minimum')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('saldo_min')
                    ->label('Saldo Minimum')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('biaya_admin_bulanan')
                    ->label('Biaya Admin/Bulan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}