<?php

namespace App\Filament\Resources\JenisRekenings;

use App\Filament\Resources\JenisRekenings\Pages\CreateJenisRekening;
use App\Filament\Resources\JenisRekenings\Pages\EditJenisRekening;
use App\Filament\Resources\JenisRekenings\Pages\ListJenisRekenings;
use App\Filament\Resources\JenisRekenings\Schemas\JenisRekeningForm;
use App\Filament\Resources\JenisRekenings\Tables\JenisRekeningsTable;
use App\Models\JenisRekening;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JenisRekeningResource extends Resource
{
    protected static ?string $model = JenisRekening::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return JenisRekeningForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JenisRekeningsTable::configure($table);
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
            'index' => ListJenisRekenings::route('/'),
            'create' => CreateJenisRekening::route('/create'),
            'edit' => EditJenisRekening::route('/{record}/edit'),
        ];
    }
}
