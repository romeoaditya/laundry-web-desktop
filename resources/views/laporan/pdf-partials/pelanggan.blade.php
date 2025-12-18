<!-- Laporan Pelanggan -->
<h2 class="section-title">
    <img src="{{ public_path('/images/icons/customer.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
    Laporan Pelanggan
</h2>

<!-- Ringkasan Pelanggan -->
<table class="report-table">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Total Member</td>
            <td>{{ number_format($data['member_count'], 0, ',', '.') }} pelanggan</td>
        </tr>
        <tr>
            <td>Total Pelanggan Non-Member</td>
            <td>{{ number_format($data['pelanggan_count'], 0, ',', '.') }} pelanggan</td>
        </tr>
        <tr style="font-weight: bold; background-color: #4a5568 !important; color: white;">
            <td>Total Keseluruhan Pelanggan</td>
            <td>{{ number_format($data['total_customers'], 0, ',', '.') }} pelanggan</td>
        </tr>
    </tbody>
</table>

<!-- Top 10 Pelanggan -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    <img src="{{ public_path('/images/icons/customer-experience.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
     Top 10 Pelanggan Terbaik
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 5%;">Rank</th>
            <th style="width: 35%;">Nama Pelanggan</th>
            <th style="width: 15%;">Tipe</th>
            <th style="width: 20%;">Total Transaksi</th>
            <th style="width: 25%;">Total Pengeluaran</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data['top_customers'] as $index => $customer)
        <tr>
            <td style="text-align: center; font-weight: bold;">
                @if($index === 0)
                    <img src="{{ public_path('/images/icons/1st.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
                @elseif($index === 1)
                    <img src="{{ public_path('/images/icons/2nd.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
                @elseif($index === 2)
                    <img src="{{ public_path('/images/icons/3rd.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
                @else
                    {{ $index + 1 }}
                @endif
            </td>
            <td>{{ $customer['nama'] }}</td>
            <td>
                <span style="
                    padding: 4px 8px; 
                    border-radius: 4px; 
                    font-size: 11px;
                    font-weight: bold;
                    {{ $customer['type'] === 'Member' ? 'background-color: #d4edda; color: #155724;' : 'background-color: #cce5ff; color: #004085;' }}
                ">
                    {{ $customer['type'] }}
                </span>
            </td>
            <td style="text-align: center;">{{ number_format($customer['total_transaksi'], 0, ',', '.') }}x</td>
            <td style="text-align: right;">Rp {{ number_format($customer['total_spent'], 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 20px; color: #718096;">
                Tidak ada data pelanggan pada periode ini
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Grafik Perbandingan (Optional - menggunakan teks) -->
<h3 style="margin-top: 30px; margin-bottom: 15px; color: #2d3748; font-size: 18px;">
    <img src="{{ public_path('/images/icons/gpahic.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
    Perbandingan Member vs Non-Member
</h3>
<table class="report-table">
    <thead>
        <tr>
            <th>Tipe Pelanggan</th>
            <th>Jumlah</th>
            <th>Persentase</th>
            <th style="width: 40%;">Visualisasi</th>
        </tr>
    </thead>
    <tbody>
        @php
            $total = $data['total_customers'] > 0 ? $data['total_customers'] : 1;
            $memberPercentage = ($data['member_count'] / $total) * 100;
            $pelangganPercentage = ($data['pelanggan_count'] / $total) * 100;
        @endphp
        <tr>
            <td><strong>Member</strong></td>
            <td>{{ number_format($data['member_count'], 0, ',', '.') }}</td>
            <td>{{ number_format($memberPercentage, 1) }}%</td>
            <td>
                <div style="background-color: #e2e8f0; border-radius: 4px; height: 20px; position: relative; overflow: hidden;">
                    <div style="background-color: #48bb78; height: 100%; width: {{ $memberPercentage }}%;"></div>
                </div>
            </td>
        </tr>
        <tr>
            <td><strong>Non-Member</strong></td>
            <td>{{ number_format($data['pelanggan_count'], 0, ',', '.') }}</td>
            <td>{{ number_format($pelangganPercentage, 1) }}%</td>
            <td>
                <div style="background-color: #e2e8f0; border-radius: 4px; height: 20px; position: relative; overflow: hidden;">
                    <div style="background-color: #4299e1; height: 100%; width: {{ $pelangganPercentage }}%;"></div>
                </div>
            </td>
        </tr>
    </tbody>
</table>