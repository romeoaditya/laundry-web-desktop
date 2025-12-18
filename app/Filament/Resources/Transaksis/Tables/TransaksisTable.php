<?php

namespace App\Filament\Resources\Transaksis\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TransaksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_invoice')
                    ->label('Invoice')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Invoice disalin!')
                    ->weight('medium'),
                    
                TextColumn::make('outlet.nama')
                    ->label('Outlet')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                    
                TextColumn::make('member.nama')
                    ->label('Member')
                    ->searchable()
                    ->placeholder('Non Member')
                    ->color('primary')
                    ->icon('heroicon-m-user')
                    ->toggleable(),
                    
                TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan')
                    ->searchable()
                    ->placeholder('Member')
                    ->color('primary')
                    ->icon('heroicon-m-user')
                    ->toggleable(),

                    
                TextColumn::make('tanggal')
                    ->label('Tgl Masuk')
                    ->date('d/m/Y')
                    ->sortable()
                    ->icon('heroicon-m-calendar'),
                    
                TextColumn::make('batas_waktu')
                    ->label('Tgl Selesai')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn ($record) => 
                        now()->gt($record->batas_waktu) && $record->status !== 'selesai' 
                            ? 'danger' 
                            : 'success'
                    )
                    ->icon('heroicon-m-clock'),
                    
                TextColumn::make('total_harga')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->getStateUsing(function ($record) {
                        $subtotal = $record->detailTransaksis->sum(function ($detail) {
                            return $detail->qty * $detail->paket->harga;
                        });
                        return $subtotal + $record->biaya_tambahan + $record->pajak - $record->diskon;
                    }),
                    
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'gray' => 'baru',
                        'warning' => 'proses',
                        'success' => 'selesai',
                        'primary' => 'diambil',
                    ])
                    ->icons([
                        'heroicon-m-document-plus' => 'baru',
                        'heroicon-m-cog-6-tooth' => 'proses',
                        'heroicon-m-check-circle' => 'selesai',
                        'heroicon-m-hand-raised' => 'diambil',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                    
                TextColumn::make('dibayar')
                    ->label('Pembayaran')
                    ->badge()
                    ->colors([
                        'danger' => 'belum_dibayar',
                        'success' => 'dibayar',
                    ])
                    ->icons([
                        'heroicon-m-x-circle' => 'belum_dibayar',
                        'heroicon-m-check-circle' => 'dibayar',
                    ])
                    ->formatStateUsing(fn (string $state): string =>
                        $state === 'belum_dibayar' ? 'Belum Lunas' : 'Lunas'
                    ),
                    
                TextColumn::make('user.name')
                    ->label('Admin')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                    
                // Hidden columns - bisa ditampilkan via toggle
                TextColumn::make('tanggal_bayar')
                    ->label('Tgl Bayar')
                    ->date('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('biaya_tambahan')
                    ->label('Biaya Tambahan')
                    ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('diskon')
                    ->label('Diskon')
                    ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('pajak')
                    ->label('Pajak')
                    ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\Filter::make('tanggal')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('dari')
                            ->label('Dari Tanggal'),
                        \Filament\Forms\Components\DatePicker::make('sampai')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari'],
                                fn ($q, $date) => $q->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn ($q, $date) => $q->whereDate('tanggal', '<=', $date),
                            );
                    }),
                    
                SelectFilter::make('status')
                    ->label('Status Laundry')
                    ->options([
                        'baru' => 'Baru',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                        'diambil' => 'Diambil',
                    ])
                    ->placeholder('Semua Status'),
                    
                SelectFilter::make('dibayar')
                    ->label('Status Pembayaran')
                    ->options([
                        'dibayar' => 'Sudah Dibayar',
                        'belum_dibayar' => 'Belum Dibayar',
                    ])
                    ->placeholder('Semua Pembayaran'),
                    
                SelectFilter::make('member_type')
                    ->label('Tipe Customer')
                    ->options([
                        'with' => 'Member',
                        'without' => 'Non Member',
                    ])
                    ->query(function (Builder $query, $value) {
                        if ($value === 'with') {
                            return $query->whereNotNull('member_id');
                        }
                        if ($value === 'without') {
                            return $query->whereNull('member_id');
                        }
                        return $query;
                    })
                    ->placeholder('Semua Tipe'),

                SelectFilter::make('member_id')
                    ->label('Nama Member')
                    ->relationship('member', 'nama')
                    ->searchable()
                    ->preload()
                    ->placeholder('Semua Member'),

                SelectFilter::make('outlet_id')
                    ->label('Outlet')
                    ->relationship('outlet', 'nama')
                    ->searchable()
                    ->preload()
                    ->placeholder('Semua Outlet'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->color('info')
                    ->icon('heroicon-o-eye'),
                    
                Action::make('print')
                    ->label('Print')
                    ->color('warning')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Model $record) => route('transaksi.print', $record), true),
                    
                EditAction::make()
                    ->color('primary')
                    ->icon('heroicon-o-pencil'),
                    
                DeleteAction::make()
                    ->color('danger')
                    ->icon('heroicon-o-trash'),
            ])
            ->bulkActions([
                
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    Action::make('mark_as_paid')
                        ->label('Tandai Sebagai Lunas')
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['dibayar' => 'dibayar']);
                            });
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Tandai Sebagai Lunas')
                        ->modalDescription('Apakah Anda yakin ingin menandai transaksi terpilih sebagai sudah dibayar?'),
                        
                    Action::make('update_status')
                        ->label('Update Status')
                        ->color('primary')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            \Filament\Forms\Components\Select::make('status')
                                ->label('Status Baru')
                                ->options([
                                    'baru' => 'Baru',
                                    'proses' => 'Proses',
                                    'selesai' => 'Selesai',
                                    'diambil' => 'Diambil',
                                ])
                                ->required(),
                        ])
                        ->action(function ($records, array $data) {
                            $records->each(function ($record) use ($data) {
                                $record->update(['status' => $data['status']]);
                            });
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->poll('30s') // Auto refresh setiap 30 detik
            ->deferLoading()
            ->persistFiltersInSession()
            ->persistSortInSession();
    }
}
