<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Member;
use App\Models\Pelanggan;
use App\Models\Outlet;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
    /**
     * Generate report based on type and parameters
     */
    public function generate(Request $request)
    {
        // Validate parameters
        $request->validate([
            'report_type' => 'required|in:dashboard,transaksi,keuangan,pelanggan,operasional',
            'periode' => 'required|in:hari_ini,minggu_ini,bulan_ini,custom',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'outlet_id' => 'nullable|exists:outlets,id',
            'format' => 'required|in:view,pdf,excel'
        ]);

        // Set date range based on periode
        $dateRange = $this->getDateRange($request->periode, $request->start_date, $request->end_date);
        
        // Generate report data based on type
        $reportData = match($request->report_type) {
            'dashboard' => $this->generateDashboardReport($dateRange, $request->outlet_id),
            'transaksi' => $this->generateTransaksiReport($dateRange, $request->outlet_id),
            'keuangan' => $this->generateKeuanganReport($dateRange, $request->outlet_id),
            'pelanggan' => $this->generatePelangganReport($dateRange, $request->outlet_id),
            'operasional' => $this->generateOperasionalReport($dateRange, $request->outlet_id),
        };

        // Return data based on requested format
        return match($request->format) {
            'view' => view('laporan.view', compact('reportData', 'request')),
            'pdf' => $this->generatePDF($reportData, $request),
            'excel' => $this->generateExcel($reportData, $request)
        };
    }

    /**
     * Generate Dashboard Summary Report
     * DISESUAIKAN dengan migration: menggunakan kolom 'tanggal' bukan 'created_at'
     */
    private function generateDashboardReport($dateRange, $outletId = null): array
    {
        // Query menggunakan kolom 'tanggal' sesuai migration
        $query = Transaksi::whereBetween('tanggal', [$dateRange['start'], $dateRange['end']]);
        
        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        // Get transaksi dengan eager loading untuk menghindari N+1 query
        $transaksis = $query->clone()
            ->with(['detailTransaksis.paket', 'outlet', 'user', 'member', 'pelanggan'])
            ->get();

        // Total pendapatan (yang sudah dibayar)
        $totalPendapatanHariIni = $transaksis
            ->where('dibayar', 'dibayar')
            ->sum(function ($t) {
                return $this->calculateTotal($t);
            });

        // Total transaksi
        $totalTransaksiHariIni = $transaksis->count();
        
        // Transaksi pending (status: baru atau proses)
        $transaksiPending = $transaksis->whereIn('status', ['baru', 'proses'])->count();
        
        // Transaksi siap diambil (status: selesai)
        $transaksiSiapDiambil = $transaksis->where('status', 'selesai')->count();
        
        // Data master (tidak tergantung periode)
        $totalOutlet = Outlet::count();
        $totalPelanggan = Pelanggan::count();
        $totalMember = Member::count();

        return [
            'type' => 'dashboard',
            'periode' => $dateRange,
            'data' => [
                'total_pendapatan_hari_ini' => $totalPendapatanHariIni,
                'total_transaksi_hari_ini' => $totalTransaksiHariIni,
                'transaksi_pending' => $transaksiPending,
                'transaksi_siap_diambil' => $transaksiSiapDiambil,
                'total_outlet' => $totalOutlet,
                'total_pelanggan' => $totalPelanggan,
                'total_member' => $totalMember
            ]
        ];
    }

    /**
     * Generate Transaksi Report
     */
    private function generateTransaksiReport($dateRange, $outletId = null): array
    {
        $query = Transaksi::with(['outlet', 'user', 'member', 'pelanggan', 'detailTransaksis.paket'])
            ->whereBetween('tanggal', [$dateRange['start'], $dateRange['end']]);
        
        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        $transaksis = $query->get();

        // Group by status
        $statusBreakdown = $transaksis->groupBy('status')->map->count();

        // Group by outlet - handle null outlet
        $outletBreakdown = $transaksis->groupBy(function($item) {
            return $item->outlet ? $item->outlet->nama : 'Tidak ada outlet';
        })->map->count();

        // Group by user - handle null user
        $userBreakdown = $transaksis->groupBy(function($item) {
            return $item->user ? $item->user->name : 'Tidak ada user';
        })->map->count();

        return [
            'type' => 'transaksi',
            'periode' => $dateRange,
            'data' => [
                'transaksis' => $transaksis,
                'total_transaksi' => $transaksis->count(),
                'status_breakdown' => $statusBreakdown,
                'outlet_breakdown' => $outletBreakdown,
                'user_breakdown' => $userBreakdown
            ]
        ];
    }

    /**
     * Generate Keuangan Report
     */
    private function generateKeuanganReport($dateRange, $outletId = null): array
    {
        $query = Transaksi::with('detailTransaksis.paket')
            ->whereBetween('tanggal', [$dateRange['start'], $dateRange['end']]);
        
        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        $transaksis = $query->get();

        // Pendapatan kotor (subtotal dari semua transaksi)
        $pendapatanKotor = $transaksis->sum(function ($t) {
            if (!$t->detailTransaksis || $t->detailTransaksis->isEmpty()) {
                return 0;
            }
            return $t->detailTransaksis->sum(function ($d) {
                if (!$d->paket) {
                    return 0;
                }
                return $d->qty * $d->paket->harga;
            });
        });

        // Biaya tambahan, pajak, diskon
        $totalBiayaTambahan = $transaksis->sum('biaya_tambahan') ?? 0;
        $totalPajak = $transaksis->sum('pajak') ?? 0;
        $totalDiskon = $transaksis->sum('diskon') ?? 0;

        // Pendapatan bersih = kotor + biaya_tambahan + pajak - diskon
        $pendapatanBersih = $pendapatanKotor + $totalBiayaTambahan + $totalPajak - $totalDiskon;

        // Outstanding payment (belum_dibayar)
        $outstandingPayment = $transaksis
            ->where('dibayar', 'belum_dibayar')
            ->sum(function ($t) {
                return $this->calculateTotal($t);
            });

        return [
            'type' => 'keuangan',
            'periode' => $dateRange,
            'data' => [
                'pendapatan_kotor' => $pendapatanKotor,
                'pendapatan_bersih' => $pendapatanBersih,
                'total_biaya_tambahan' => $totalBiayaTambahan,
                'total_pajak' => $totalPajak,
                'total_diskon' => $totalDiskon,
                'outstanding_payment' => $outstandingPayment
            ]
        ];
    }

 /**
     * Generate Pelanggan Report
     */
private function generatePelangganReport($dateRange, $outletId = null): array
{
    $query = Transaksi::with(['member', 'pelanggan', 'detailTransaksis.paket'])
        ->whereBetween('tanggal', [$dateRange['start'], $dateRange['end']]);

    if ($outletId) {
        $query->where('outlet_id', $outletId);
    }

    $transaksis = $query->get();

    // Gunakan nama pelanggan/member sebagai key agar bisa update total_spent dengan benar
    $allCustomers = collect();

    foreach ($transaksis as $t) {
        if ($t->member_id && $t->member) {
            $nama = $t->member->nama;
            $type = 'Member';
        } elseif ($t->pelanggan_id && $t->pelanggan) {
            $nama = $t->pelanggan->nama;
            $type = 'Pelanggan';
        } else {
            $nama = $t->nama_pelanggan ?? 'Non-Member';
            $type = 'Pelanggan';
        }

        // Update atau tambahkan customer
        if ($allCustomers->has($nama)) {
            $customer = $allCustomers->get($nama);
            $customer['total_transaksi'] += 1;
            $customer['total_spent'] += $this->calculateTotal($t);
            $allCustomers->put($nama, $customer);
        } else {
            $allCustomers->put($nama, [
                'nama' => $nama,
                'type' => $type,
                'total_transaksi' => 1,
                'total_spent' => $this->calculateTotal($t),
            ]);
        }
    }

    // Sort descending berdasarkan total_spent dan ambil top 10
    $topCustomers = $allCustomers->sortByDesc('total_spent')->take(10)->values();

    // Hitung jumlah member & non-member
    $memberCount = $allCustomers->where('type', 'Member')->count();
    $pelangganCount = $allCustomers->where('type', 'Pelanggan')->count();

    return [
        'type' => 'pelanggan',
        'periode' => $dateRange,
        'data' => [
            'top_customers' => $topCustomers,
            'member_count' => $memberCount,
            'pelanggan_count' => $pelangganCount,
            'total_customers' => $memberCount + $pelangganCount
        ]
    ];
}


    /**
     * Generate Operasional Report
     */
    private function generateOperasionalReport($dateRange, $outletId = null): array
    {
        $query = Transaksi::with(['outlet', 'user', 'detailTransaksis.paket'])
            ->whereBetween('tanggal', [$dateRange['start'], $dateRange['end']]);
        
        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        $transaksis = $query->get();

        // Status cucian
        $statusCucian = $transaksis->groupBy('status')->map->count();

        // Overdue items (melewati batas_waktu dan belum selesai/diambil)
        $now = Carbon::now();
        $overdueItems = $transaksis->filter(function ($t) use ($now) {
            return $t->batas_waktu < $now && !in_array($t->status, ['selesai', 'diambil']);
        });

        // Productivity per user
        $userProductivity = $transaksis->groupBy(function($item) {
            return $item->user ? $item->user->name : 'Tidak ada user';
        })->map(function ($userTransaksis) {
            return [
                'total_transaksi' => $userTransaksis->count(),
                'total_pendapatan' => $userTransaksis->sum(function ($t) {
                    return $this->calculateTotal($t);
                })
            ];
        });

        return [
            'type' => 'operasional',
            'periode' => $dateRange,
            'data' => [
                'status_cucian' => $statusCucian,
                'overdue_items' => $overdueItems->count(),
                'overdue_detail' => $overdueItems,
                'user_productivity' => $userProductivity
            ]
        ];
    }

    /**
     * Helper: Calculate total for a transaction
     * Formula: subtotal + biaya_tambahan + pajak - diskon
     */
    private function calculateTotal($transaksi): int|float
    {
        if (!$transaksi->detailTransaksis || $transaksi->detailTransaksis->isEmpty()) {
            Log::warning("Transaksi {$transaksi->kode_invoice} tidak memiliki detail transaksi");
            return 0;
        }

        $subtotal = $transaksi->detailTransaksis->sum(function ($d) {
            if (!$d->paket) {
                Log::warning("Detail transaksi ID {$d->id} tidak memiliki paket");
                return 0;
            }
            return $d->qty * $d->paket->harga;
        });

        return $subtotal 
            + ($transaksi->biaya_tambahan ?? 0) 
            + ($transaksi->pajak ?? 0) 
            - ($transaksi->diskon ?? 0);
    }

    /**
     * Get date range based on periode
     */
    private function getDateRange($periode, $startDate = null, $endDate = null): array
    {
        return match($periode) {
            'hari_ini' => [
                'start' => Carbon::today(),
                'end' => Carbon::today()->endOfDay(),
                'label' => 'Hari Ini'
            ],
            'minggu_ini' => [
                'start' => Carbon::now()->startOfWeek(),
                'end' => Carbon::now()->endOfWeek(),
                'label' => 'Minggu Ini'
            ],
            'bulan_ini' => [
                'start' => Carbon::now()->startOfMonth(),
                'end' => Carbon::now()->endOfMonth(),
                'label' => 'Bulan Ini'
            ],
            'custom' => [
                'start' => Carbon::parse($startDate),
                'end' => Carbon::parse($endDate)->endOfDay(),
                'label' => "Custom: {$startDate} - {$endDate}"
            ]
        };
    }

    /**
     * Generate PDF report
     */
    private function generatePDF($reportData, $request)
    {
        try {
            $pdf = Pdf::loadView('laporan.pdf', compact('reportData', 'request'));
            
            $filename = "laporan_{$reportData['type']}_" . Carbon::now()->format('Y-m-d_H-i-s') . ".pdf";
            
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error("Error generating PDF: " . $e->getMessage());
            return back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Generate Excel report (placeholder)
     */
    private function generateExcel($reportData, $request)
    {
        // TODO: Implement Excel export using Laravel Excel
        return response()->json([
            'message' => 'Excel export akan tersedia segera',
            'data' => $reportData
        ]);
    }

    /**
     * Legacy method - untuk backward compatibility
     * Tetap menggunakan query lama Anda
     */
    public function generateOld()
    {
        try {
            // Query transaksi yang sudah dibayar
            $transaksi = Transaksi::where('dibayar', 'dibayar')
                ->with('detailTransaksis.paket')
                ->get();
            
            // Hitung total pendapatan
            $totalPendapatan = $transaksi->sum(function ($t) {
                return $this->calculateTotal($t);
            });

            $totalMember = Member::count();
            $totalPelanggan = Pelanggan::count();
            $totalOutlet = Outlet::count();

            $pdf = Pdf::loadView('laporan.pdf_old', [
                'transaksi' => $transaksi,
                'totalPendapatan' => $totalPendapatan,
                'totalMember' => $totalMember,
                'totalPelanggan' => $totalPelanggan,
                'totalOutlet' => $totalOutlet,
            ]);

            $tanggal = Carbon::now()->format('Y-m-d_H-i-s');
            return $pdf->download("laporan_laundry_{$tanggal}.pdf");
        } catch (\Exception $e) {
            Log::error("Error generating old PDF: " . $e->getMessage());
            return back()->with('error', 'Gagal generate laporan: ' . $e->getMessage());
        }
    }
}
