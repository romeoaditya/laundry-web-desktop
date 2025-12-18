<!-- Laporan Operasional -->
<h2 class="section-title">
    <img src="{{ public_path('/images/icons/settings.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
    Laporan Operasional
</h2>

<!-- Status Cucian -->
<h3 style="margin-top: 20px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    📋 Status Cucian
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 40%;">Status</th>
            <th style="width: 30%;">Jumlah</th>
            <th style="width: 30%;">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @php
            $totalStatus = collect($data['status_cucian'])->sum();
            $statusLabels = [
                'baru' => 'Baru',
                'proses' => 'Dalam Proses',
                'selesai' => 'Selesai',
                'diambil' => 'Sudah Diambil'
            ];
            $statusColors = [
                'baru' => '#fbbf24',
                'proses' => '#3b82f6',
                'selesai' => '#10b981',
                'diambil' => '#6b7280'
            ];
        @endphp
        @foreach($statusLabels as $key => $label)
            @php
                $count = $data['status_cucian'][$key] ?? 0;
                $percentage = $totalStatus > 0 ? ($count / $totalStatus) * 100 : 0;
            @endphp
            <tr>
                <td>
                    <span style="
                        display: inline-block;
                        width: 12px;
                        height: 12px;
                        border-radius: 50%;
                        background-color: {{ $statusColors[$key] }};
                        margin-right: 8px;
                    "></span>
                    <strong>{{ $label }}</strong>
                </td>
                <td style="text-align: center;">{{ number_format($count, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ number_format($percentage, 1) }}%</td>
            </tr>
        @endforeach
        <tr style="font-weight: bold; background-color: #4a5568 !important; color: white;">
            <td>Total</td>
            <td style="text-align: center;">{{ number_format($totalStatus, 0, ',', '.') }}</td>
            <td style="text-align: center;">100%</td>
        </tr>
    </tbody>
</table>

<!-- Overdue Items -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    ⚠️ Cucian Terlambat (Overdue)
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 20%;">Kode Invoice</th>
            <th style="width: 25%;">Pelanggan</th>
            <th style="width: 15%;">Batas Waktu</th>
            <th style="width: 15%;">Terlambat</th>
            <th style="width: 20%;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data['overdue_detail'] as $index => $transaksi)
            @php
                $daysOverdue = now()->diffInDays($transaksi->batas_waktu);
            @endphp
            <tr style="background-color: {{ $daysOverdue > 3 ? '#fee2e2' : '#fef3c7' }} !important;">
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $transaksi->kode_invoice }}</strong></td>
                <td>
                    @if($transaksi->member)
                        {{ $transaksi->member->nama }} <span style="font-size: 10px; color: #059669;">(Member)</span>
                    @elseif($transaksi->pelanggan)
                        {{ $transaksi->pelanggan->nama }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $transaksi->batas_waktu->format('d/m/Y H:i') }}</td>
                <td style="text-align: center; color: #dc2626; font-weight: bold;">
                    {{ $daysOverdue }} hari
                </td>
                <td style="text-align: center;">
                    <span style="
                        padding: 4px 8px;
                        border-radius: 4px;
                        font-size: 11px;
                        font-weight: bold;
                        background-color: #fbbf24;
                        color: #78350f;
                    ">
                        {{ strtoupper($transaksi->status) }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px; color: #10b981; background-color: #d1fae5 !important;">
                    ✅ Tidak ada cucian yang terlambat. Kerja bagus!
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@if($data['overdue_items'] > 0)
<div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 12px; margin-top: 15px; border-radius: 4px;">
    <strong style="color: #92400e;">⚠️ Perhatian:</strong> 
    <span style="color: #78350f;">Terdapat {{ $data['overdue_items'] }} cucian yang melewati batas waktu. Segera hubungi pelanggan!</span>
</div>
@endif

<!-- Produktivitas User -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    👤 Produktivitas Karyawan
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 5%;">Rank</th>
            <th style="width: 35%;">Nama Karyawan</th>
            <th style="width: 30%;">Total Transaksi</th>
            <th style="width: 30%;">Total Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        @php
            $sortedUsers = collect($data['user_productivity'])->sortByDesc('total_pendapatan');
        @endphp
        @forelse($sortedUsers as $userName => $productivity)
            <tr>
                <td style="text-align: center; font-weight: bold;">
                    {{ $loop->iteration }}
                </td>
                <td>{{ $userName }}</td>
                <td style="text-align: center;">{{ number_format($productivity['total_transaksi'], 0, ',', '.') }}x</td>
                <td style="text-align: right;">Rp {{ number_format($productivity['total_pendapatan'], 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 20px; color: #718096;">
                    Tidak ada data produktivitas pada periode ini
                </td>
            </tr>
        @endforelse
    </tbody>
</table>