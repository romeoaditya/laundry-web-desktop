<?php

namespace App\Filament\Resources\Pakets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PaketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('outlet.nama')
                    ->label('Outlet'),
                TextColumn::make('jenis_paket')
                    ->label('Jenis Paket')
                    ->searchable()
                    ->badge()
                    ->colors([
                        'primary' => 'kiloan',
                        'info'    => 'bed_cover',
                        'warning' => 'selimut',
                        'success' => 'kaos',
                        'gray'    => 'lain',
                    ])
                    ->formatStateUsing(fn (string $state): string =>
                        Str::of($state)->replace('_', ' ')->ucfirst()
                    ),
                TextColumn::make('nama_paket')
                    ->searchable(),
                TextColumn::make('harga')
                    ->prefix('Rp. ')
                    ->numeric(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
