<?php
namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionChart extends ChartWidget
{
    protected ?string $heading = 'Transaksi per Bulan';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $user = Auth::user();
        $isAdmin = $user->getRoleNames()->contains('super_admin') || $user->getRoleNames()->contains('owner');

        // Query transaksi dengan filter outlet
        $query = Transaksi::select(
            DB::raw('MONTH(tanggal) as month'),
            'status',
            DB::raw('COUNT(*) as total')
        );

        if (!$isAdmin && $user->outlet_id) {
            $query->where('outlet_id', $user->outlet_id);
        }

        $transaksi = $query->groupBy('month', 'status')
            ->orderBy('month')
            ->get();

        $statuses = ['baru', 'proses', 'selesai', 'diambil'];
        $months = range(1, 12);
        $labels = array_map(fn($m) => Carbon::create()->month($m)->format('F'), $months);

        $datasets = [];
        foreach ($statuses as $status) {
            $data = [];
            foreach ($months as $month) {
                $data[] = $transaksi
                    ->where('month', $month)
                    ->where('status', $status)
                    ->sum('total');
            }
            $datasets[] = [
                'label' => ucfirst($status),
                'data' => $data,
                'backgroundColor' => match($status) {
                    'baru' => 'rgba(59, 130, 246, 0.5)',
                    'proses' => 'rgba(251, 191, 36, 0.5)',
                    'selesai' => 'rgba(34, 197, 94, 0.5)',
                    'diambil' => 'rgba(239, 68, 68, 0.5)',
                    default => 'rgba(107, 114, 128, 0.5)',
                },
                'borderColor' => match($status) {
                    'baru' => 'rgba(59, 130, 246, 1)',
                    'proses' => 'rgba(251, 191, 36, 1)',
                    'selesai' => 'rgba(34, 197, 94, 1)',
                    'diambil' => 'rgba(239, 68, 68, 1)',
                    default => 'rgba(107, 114, 128, 1)',
                },
            ];
        }

        return [
            'labels' => $labels,
            'datasets' => $datasets,
            'options' => [
                'scales' => [
                    'y' => [
                        'ticks' => [
                            'precision' => 0,
                            'stepSize' => 1,
                            'callback' => fn($value) => (int)$value,
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
