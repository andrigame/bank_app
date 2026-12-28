<?php

namespace App\Filament\Resources\Nasabahs;

use App\Filament\Resources\Nasabahs\Pages\CreateNasabah;
use App\Filament\Resources\Nasabahs\Pages\EditNasabah;
use App\Filament\Resources\Nasabahs\Pages\ListNasabahs;
use App\Filament\Resources\Nasabahs\Pages\ViewNasabah;
use App\Filament\Resources\Nasabahs\Schemas\NasabahForm;
use App\Filament\Resources\Nasabahs\Schemas\NasabahInfolist;
use App\Filament\Resources\Nasabahs\Tables\NasabahsTable;
use App\Models\Nasabah;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NasabahResource extends Resource
{
    protected static ?string $model = Nasabah::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return NasabahForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NasabahInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NasabahsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNasabahs::route('/'),
            'create' => CreateNasabah::route('/create'),
            'view' => ViewNasabah::route('/{record}'),
            'edit' => EditNasabah::route('/{record}/edit'),
        ];
    }
}
