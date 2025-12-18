<?php

namespace App\Filament\Resources\Pakets;

use App\Filament\Resources\Pakets\Pages\CreatePaket;
use App\Filament\Resources\Pakets\Pages\EditPaket;
use App\Filament\Resources\Pakets\Pages\ListPakets;
use App\Filament\Resources\Pakets\Schemas\PaketForm;
use App\Filament\Resources\Pakets\Tables\PaketsTable;
use App\Models\Paket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PaketResource extends Resource
{
    protected static ?string $model = Paket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::InboxStack;
    protected static ?string $navigationLabel = 'Paket Cucian';
    protected static string | UnitEnum | null $navigationGroup = 'Management';
    protected static ?string $pluralLabel = 'Paket Cucian';
    public static function getNavigationSort(): ?int
    {
        return 1;
    }


    public static function form(Schema $schema): Schema
    {
        return PaketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaketsTable::configure($table);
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
            'index' => ListPakets::route('/'),
            'create' => CreatePaket::route('/create'),
            'edit' => EditPaket::route('/{record}/edit'),
        ];
    }
}
