<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Notifications\Notification;
use App\Models\Outlet;
use Filament\Forms\Components\DatePicker as ComponentsDatePicker;
use Filament\Forms\Components\Radio as ComponentsRadio;
use Filament\Forms\Components\Select as ComponentsSelect;
use Illuminate\Support\Facades\Auth;

class GenerateLaporan extends Widget implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.widgets.generate-laporan';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;

    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();
        $isAdmin = $user->getRoleNames()->contains('super_admin') || $user->getRoleNames()->contains('owner');

        $this->form->fill([
            'report_type' => 'dashboard',
            'periode' => 'hari_ini',
            'format' => 'pdf',
            'outlet_id' => ($isAdmin || !$user->outlet_id) ? null : $user->outlet_id,
        ]);
    }

    public function form(Schema $form): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->getRoleNames()->contains('super_admin') || $user->getRoleNames()->contains('owner');

        return $form
            ->schema([
                Section::make('Pilih Jenis Laporan')
                    ->schema([
                        ComponentsRadio::make('report_type')
                            ->label('')
                            ->options([
                                'dashboard' => 'Dashboard Summary - Ringkasan data real-time untuk monitoring harian',
                                'transaksi' => 'Laporan Transaksi - Detail transaksi berdasarkan periode dan filter',
                                'keuangan' => 'Laporan Keuangan - Analisis finansial dan pendapatan detail',
                                'pelanggan' => 'Laporan Pelanggan - Analisis customer dan retention',
                                'operasional' => 'Laporan Operasional - Monitoring operasi dan produktivitas'
                            ])
                            ->required()
                            ->default('dashboard'),
                    ]),

                Section::make('Parameter & Filter')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                ComponentsSelect::make('periode')
                                    ->label('Periode Waktu')
                                    ->options([
                                        'hari_ini' => 'Hari Ini',
                                        'minggu_ini' => 'Minggu Ini',
                                        'bulan_ini' => 'Bulan Ini',
                                        'custom' => 'Custom Range'
                                    ])
                                    ->default('hari_ini')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state !== 'custom') {
                                            $set('start_date', null);
                                            $set('end_date', null);
                                        }
                                    }),

                                ComponentsSelect::make('outlet_id')
                                    ->label('Filter Outlet')
                                    ->placeholder('Semua Outlet')
                                    ->options(
                                        $isAdmin 
                                            ? Outlet::pluck('nama', 'id')
                                            : Outlet::where('id', $user->outlet_id)->pluck('nama', 'id')
                                    )
                                    ->disabled(!$isAdmin) // Kasir tidak bisa ubah
                                    ->searchable(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                ComponentsDatePicker::make('start_date')
                                    ->label('Tanggal Mulai')
                                    ->visible(fn (callable $get) => $get('periode') === 'custom')
                                    ->required(fn (callable $get) => $get('periode') === 'custom')
                                    ->maxDate(now())
                                    ->native(false),

                                ComponentsDatePicker::make('end_date')
                                    ->label('Tanggal Akhir')
                                    ->visible(fn (callable $get) => $get('periode') === 'custom')
                                    ->required(fn (callable $get) => $get('periode') === 'custom')
                                    ->minDate(fn (callable $get) => $get('start_date'))
                                    ->maxDate(now())
                                    ->native(false),
                            ]),
                    ]),

                Section::make('Format Output')
                    ->schema([
                        ComponentsRadio::make('format')
                            ->label('')
                            ->options([
                                'pdf' => 'PDF Download - Download laporan dalam format PDF',
                                'view' => 'Dashboard View - Tampilkan di browser (coming soon)',
                            ])
                            ->default('pdf')
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function generateLaporan(): void
    {
        $data = $this->form->getState();

        if ($data['periode'] === 'custom') {
            if (empty($data['start_date']) || empty($data['end_date'])) {
                Notification::make()
                    ->title('Error')
                    ->body('Tanggal mulai dan akhir harus diisi untuk periode custom!')
                    ->danger()
                    ->send();
                return;
            }
        }

        Notification::make()
            ->title('Generating Report...')
            ->body('Laporan sedang di-generate, mohon tunggu sebentar.')
            ->success()
            ->send();

        $this->redirect(route('laporan.generate', $data), navigate: false);
    }
}
