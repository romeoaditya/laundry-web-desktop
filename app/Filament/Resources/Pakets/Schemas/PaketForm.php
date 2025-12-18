<?php


namespace App\Filament\Resources\Pakets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PaketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('outlet_id')
                    ->relationship('outlet', 'nama')
                    ->default(Auth::user()->outlet_id) // DEFAULT OUTLET USER
                    ->disabled() // JANGAN BISA DIUBAH
                    ->dehydrated(true) // PASTIKAN TETAP TERSIMPAN
                    ->required(),
                Select::make('jenis_paket')
                    ->options([
                        'kiloan' => 'Kiloan',
                        'selimut' => 'Selimut',
                        'bed_cover' => 'Bed cover',
                        'kaos' => 'Kaos',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),
                TextInput::make('nama_paket')
                    ->required(),
                TextInput::make('harga')
                    ->prefix('Rp ')
                    ->required()
                    ->numeric(),
            ]);
    }
}
