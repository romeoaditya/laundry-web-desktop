<!-- Laporan Keuangan -->
<h2 class="section-title">
    <img src="{{ public_path('/images/icons/money-bag.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
     Ringkasan Keuangan</h2>
<table class="report-table">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Nilai</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Pendapatan Kotor</td>
            <td>Rp {{ number_format($data['pendapatan_kotor'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Biaya Tambahan</td>
            <td>Rp {{ number_format($data['total_biaya_tambahan'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pajak</td>
            <td>Rp {{ number_format($data['total_pajak'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Diskon</td>
            <td>- Rp {{ number_format($data['total_diskon'], 0, ',', '.') }}</td>
        </tr>
        <tr style="font-weight: bold; background-color: #4a5568 !important; color: white;">
            <td>Pendapatan Bersih</td>
            <td>Rp {{ number_format($data['pendapatan_bersih'], 0, ',', '.') }}</td>
        </tr>
        <tr style="background-color: #fff3cd !important;">
            <td>Outstanding Payment (Belum Dibayar)</td>
            <td>Rp {{ number_format($data['outstanding_payment'], 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>