<?php
namespace App\Filament\Resources\Transaksis\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->getRoleNames()->contains('super_admin') || $user->getRoleNames()->contains('owner');

        return $schema
            ->components([
                Wizard::make([
                    Step::make('Data Utama')
                        ->icon(Heroicon::DocumentText)
                        ->columns(2)
                        ->schema([
                        TextInput::make('kode_invoice')
                            ->label('Kode Invoice')
                            ->default(fn () => 'INV-' . strtoupper(Str::random(8)))
                            ->disabled()
                            ->dehydrated(true)
                            ->unique(ignoreRecord: true)
                            ->suffixAction(
                                Action::make('refresh_invoice')
                                    ->icon('heroicon-m-arrow-path')
                                    ->tooltip('Generate kode invoice baru')
                                    ->action(function (Set $set) {
                                        $set('kode_invoice', 'INV-' . strtoupper(Str::random(8)));
                                    })
                            ),
                        Select::make('outlet_id')
                            ->relationship('outlet', 'nama')
                            ->default($isAdmin ? null : $user->outlet_id)
                            ->disabled(!$isAdmin)
                            ->dehydrated(true)
                            ->required(),
                        Select::make('pelanggan_id')
                            ->hint('*Pelanggan non-member')
                            ->relationship('pelanggan', 'nama'),      
                        Select::make('member_id')
                            ->relationship('member', 'nama'),
                        DatePicker::make('tanggal')
                            ->required(),
                        DatePicker::make('batas_waktu')
                            ->required()
                            ->default(now()->addDays(3)),
                        DatePicker::make('tanggal_bayar'),
                    ]),
                
                Step::make('Data Pembayaran')
                    ->icon(Heroicon::CreditCard)
                    ->columns(2)
                    ->schema([
                        TextInput::make('biaya_tambahan')
                            ->numeric()
                            ->default(0),
                        TextInput::make('diskon')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(true)
                            ->hint('*Member mendapatkan diskon sebesar 5.000')
                            ->afterStateHydrated(function ($set, $get) {
                                if ($get('member_id')) {
                                    $set('diskon', 5000);
                                } else {
                                    $set('diskon', 0);
                                }
                            }),
                        TextInput::make('pajak')
                            ->numeric()
                            ->default(0),
                        Select::make('status')
                            ->options([
                                'baru' => 'Baru',
                                'proses' => 'Proses',
                                'selesai' => 'Selesai',
                                'diambil' => 'Diambil',
                            ])
                            ->required(),
                        Select::make('dibayar')
                            ->options([
                                'dibayar' => 'Dibayar',
                                'belum_dibayar' => 'Belum dibayar',
                            ])
                            ->required(),
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->default(Auth::user()->id)
                            ->disabled()
                            ->dehydrated(true)
                            ->helperText('*User yang menginput transaksi')
                            ->required()
                            ->columnSpanFull(),
                    ]),
                
                Step::make('Detail Transaksi')
                    ->icon(Heroicon::ShoppingCart)
                    ->schema([
                        Repeater::make('detailTransaksis')
                            ->label('Detail Transaksi')
                            ->columnSpanFull()
                            ->relationship('detailTransaksis')
                            ->schema([
                                Select::make('paket_id')
                                    ->relationship(
                                        'paket',
                                        'nama_paket',
                                        fn($query, callable $get) => $query->where('outlet_id', $get('../../outlet_id'))
                                    )
                                    ->getOptionLabelFromRecordUsing(fn($record) => "{$record->nama_paket} - Rp " . number_format($record->harga, 0, ',', '.'))
                                    ->required()
                                    ->live()
                                    ->columnSpan(1),
                                TextInput::make('qty')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->columnSpan(1),
                                Textarea::make('keterangan')
                                    ->placeholder('Keterangan tambahan...')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->createItemButtonLabel('Tambah Paket')
                            ->reorderableWithButtons()
                            ->collapsible(),
                    ]),
                ])
                    ->columnSpanFull(),
            ]);
    }
}
