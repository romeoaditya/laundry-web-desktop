<?php

namespace App\Filament\Resources\Transaksis;

use App\Filament\Resources\Transaksis\Pages\CreateTransaksi;
use App\Filament\Resources\Transaksis\Pages\EditTransaksi;
use App\Filament\Resources\Transaksis\Pages\ListTransaksis;
use App\Filament\Resources\Transaksis\Schemas\TransaksiForm;
use App\Filament\Resources\Transaksis\Tables\TransaksisTable;
use App\Models\Transaksi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ReceiptPercent;
    protected static string | UnitEnum | null $navigationGroup = 'Transaksi Management';
    protected static ?string $navigationLabel = 'Transaksi';
    protected static ?string $pluralLabel = 'Transaksi';
    public static function getNavigationSort(): ?int
    {
        return 2;
    }




    public static function form(Schema $schema): Schema
    {
        return TransaksiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TransaksisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
  
   
protected function mutateFormDataBeforeCreate(array $data): array
{
    // Set diskon berdasarkan member_id
    if (!empty($data['member_id'])) {
        $data['diskon'] = 5000;
    } else {
        $data['diskon'] = 0;
    }

    return $data;
}

protected function mutateFormDataBeforeSave(array $data): array
{
    // Set diskon berdasarkan member_id (untuk update juga)
    if (!empty($data['member_id'])) {
        $data['diskon'] = 5000;
    } else {
        $data['diskon'] = 0;
    }

    return $data;
}
    public static function getPages(): array
    {
        return [
            'index' => ListTransaksis::route('/'),
            'create' => CreateTransaksi::route('/create'),
            'edit' => EditTransaksi::route('/{record}/edit'),
        ];
    }
}
