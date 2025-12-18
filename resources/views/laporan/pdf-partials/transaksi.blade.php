<!-- Laporan Transaksi -->
<h2 class="section-title">
    <img src="{{ public_path('/images/icons/transaction.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
    Laporan Transaksi
</h2>

<!-- Summary -->
<table class="report-table">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <tr style="font-weight: bold; background-color: #4a5568 !important; color: white;">
            <td>Total Transaksi</td>
            <td>{{ number_format($data['total_transaksi'], 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<!-- Breakdown by Status -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    📊 Transaksi Berdasarkan Status
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 50%;">Status</th>
            <th style="width: 25%;">Jumlah</th>
            <th style="width: 25%;">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @php
            $statusLabels = [
                'baru' => ['label' => 'Baru', 'color' => '#fbbf24'],
                'proses' => ['label' => 'Dalam Proses', 'color' => '#3b82f6'],
                'selesai' => ['label' => 'Selesai', 'color' => '#10b981'],
                'diambil' => ['label' => 'Sudah Diambil', 'color' => '#6b7280']
            ];
        @endphp
        @foreach($statusLabels as $key => $info)
            @php
                $count = $data['status_breakdown'][$key] ?? 0;
                $percentage = $data['total_transaksi'] > 0 ? ($count / $data['total_transaksi']) * 100 : 0;
            @endphp
            <tr>
                <td>
                    <span style="
                        display: inline-block;
                        width: 12px;
                        height: 12px;
                        border-radius: 50%;
                        background-color: {{ $info['color'] }};
                        margin-right: 8px;
                    "></span>
                    {{ $info['label'] }}
                </td>
                <td style="text-align: center;">{{ number_format($count, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ number_format($percentage, 1) }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Breakdown by Outlet -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    🏪 Transaksi Berdasarkan Outlet
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 50%;">Outlet</th>
            <th style="width: 25%;">Jumlah</th>
            <th style="width: 25%;">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data['outlet_breakdown'] as $outletName => $count)
            @php
                $percentage = $data['total_transaksi'] > 0 ? ($count / $data['total_transaksi']) * 100 : 0;
            @endphp
            <tr>
                <td>{{ $outletName }}</td>
                <td style="text-align: center;">{{ number_format($count, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ number_format($percentage, 1) }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Breakdown by User -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    👤 Transaksi Berdasarkan Karyawan
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 50%;">Karyawan</th>
            <th style="width: 25%;">Jumlah</th>
            <th style="width: 25%;">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data['user_breakdown'] as $userName => $count)
            @php
                $percentage = $data['total_transaksi'] > 0 ? ($count / $data['total_transaksi']) * 100 : 0;
            @endphp
            <tr>
                <td>{{ $userName }}</td>
                <td style="text-align: center;">{{ number_format($count, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ number_format($percentage, 1) }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Detail Transaksi -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    📝 Detail Transaksi
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 15%;">Kode Invoice</th>
            <th style="width: 15%;">Tanggal</th>
            <th style="width: 20%;">Pelanggan</th>
            <th style="width: 15%;">Outlet</th>
            <th style="width: 15%;">Total</th>
            <th style="width: 15%;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data['transaksis'] as $index => $transaksi)
            @php
                // Hitung total transaksi
                $subtotal = $transaksi->detailTransaksis->sum(function ($d) {
                    return $d->qty * ($d->paket ? $d->paket->harga : 0);
                });
                $total = $subtotal + ($transaksi->biaya_tambahan ?? 0) + ($transaksi->pajak ?? 0) - ($transaksi->diskon ?? 0);
                
                $statusColors = [
                    'baru' => 'background-color: #fef3c7; color: #78350f;',
                    'proses' => 'background-color: #dbeafe; color: #1e40af;',
                    'selesai' => 'background-color: #d1fae5; color: #065f46;',
                    'diambil' => 'background-color: #e5e7eb; color: #374151;'
                ];
            @endphp
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $transaksi->kode_invoice }}</strong></td>
                <td>{{ $transaksi->tanggal->format('d/m/Y') }}</td>
                <td>
                    @if($transaksi->member)
                        {{ $transaksi->member->nama }} <span style="font-size: 10px; color: #059669;">(M)</span>
                    @elseif($transaksi->pelanggan)
                        {{ $transaksi->pelanggan->nama }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $transaksi->outlet ? $transaksi->outlet->nama : '-' }}</td>
                <td style="text-align: right;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                <td style="text-align: center;">
                    <span style="
                        padding: 4px 8px;
                        border-radius: 4px;
                        font-size: 10px;
                        font-weight: bold;
                        {{ $statusColors[$transaksi->status] ?? '' }}
                    ">
                        {{ strtoupper($transaksi->status) }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px; color: #718096;">
                    Tidak ada transaksi pada periode ini
                </td>
            </tr>
        @endforelse
    </tbody>
</table>