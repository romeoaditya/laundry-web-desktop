<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Transaksi;
use App\Models\Member;
use App\Models\Pelanggan;
use App\Models\Outlet;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $user = Auth::user();
        $isAdmin = $user->getRoleNames()->contains('super_admin') || $user->getRoleNames()->contains('owner');

        // Query transaksi dengan filter outlet
        $transaksiQuery = Transaksi::where('dibayar', 'dibayar');
        if (!$isAdmin && $user->outlet_id) {
            $transaksiQuery->where('outlet_id', $user->outlet_id);
        }

        $totalPendapatan = $transaksiQuery->get()->sum(function ($transaksi) {
            $subtotal = $transaksi->detailTransaksis->sum(function ($detail) {
                return $detail->qty * $detail->paket->harga;
            });
            return $subtotal + $transaksi->biaya_tambahan + $transaksi->pajak - $transaksi->diskon;
        });

        // Member, Pelanggan, Outlet hanya untuk Admin/Super Admin
        $stats = [
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalPendapatan, 0, ',', '.'))
                ->description('Pendapatan dari transaksi lunas')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];

        // Tambahkan stats untuk admin/super_admin
        if ($isAdmin) {
            $stats[] = Stat::make('Total Member', Member::count())
                ->description('Jumlah member aktif')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary');

            $stats[] = Stat::make('Total Pelanggan', Pelanggan::count())
                ->description('Jumlah pelanggan non-member')
                ->descriptionIcon('heroicon-m-user')
                ->color('warning');

            $stats[] = Stat::make('Total Outlet', Outlet::count())
                ->description('Jumlah outlet')
                ->color('secondary');
        } elseif ($user->outlet_id && $user->outlet) {
            // Untuk kasir yang punya outlet_id
            $stats[] = Stat::make('Outlet', $user->outlet->nama)
                ->description('Outlet terpilih')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('info');
        }

        return $stats;
    }
}
