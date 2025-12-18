<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/invoice.css') }}">
    <title>NOTA LAUNDRY - {{ $transaksi->kode_invoice }}</title>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <div class="logo"><img src="{{ asset('images/logo-light.png') }}" alt="CleanWave"></div>
            <div class="outlet-name">{{ $transaksi->outlet->nama ?? 'OUTLET UTAMA' }}</div>
            <div class="outlet-info">{{ $transaksi->outlet->alamat ?? 'Jl. Contoh No. 123' }}</div>
            <div class="outlet-info">Telp: {{ $transaksi->outlet->telepon ?? '(021) 12345678' }}</div>
            <div class="outlet-info">{{ $transaksi->outlet->email ?? 'info@laundry.com' }}</div>
        </div>

        <!-- Invoice Info -->
        <div class="section">
            <div class="row">
                <span>No. Invoice:</span>
                <span class="bold">{{ $transaksi->kode_invoice }}</span>
            </div>
            <div class="row">
                <span>Tanggal:</span>
                <span>{{ $transaksi->tanggal->format('d/m/Y H:i') }}</span>
            </div>
            <div class="row">
                <span>Kasir:</span>
                <span>{{ $transaksi->user->name }}</span>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="section">
            <div class="section-title">INFORMASI PELANGGAN</div>
            <div class="row">
                <span>Nama:</span>
                <span class="bold">{{ $transaksi->member->nama ?? $transaksi->pelanggan->nama }}</span>
            </div>
            @if($transaksi->member)
            <div class="row">
                <span>Telepon:</span>
                <span>{{ $transaksi->member->no_telp ?? '-' }}</span>
            </div>
            <div class="row">
                <span>Member:</span>
                <span>{{ $transaksi->member->kode_member ?? '-' }}</span>
            </div>
            @endif
            <div class="row">
                <span>Tgl Masuk:</span>
                <span>{{ $transaksi->tanggal->format('d/m/Y') }}</span>
            </div>
            <div class="row">
                <span>Tgl Selesai:</span>
                <span>{{ $transaksi->batas_waktu->format('d/m/Y') }}</span>
            </div>
        </div>

        <!-- Items -->
        <div class="section">
            <div class="section-title">DETAIL LAYANAN</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp
                    @forelse($transaksi->detailTransaksis as $detail)
                    @php 
                        $itemTotal = $detail->qty * $detail->paket->harga;
                        $subtotal += $itemTotal;
                    @endphp
                    <tr>
                        <td>{{ $detail->paket->nama_paket }}</td>
                        <td class="text-center">{{ $detail->qty }}</td>
                        <td class="text-right">{{ number_format($detail->paket->harga, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($itemTotal, 0, ',', '.') }}</td>
                    </tr>
                    @if($detail->keterangan)
                    <tr>
                        <td colspan="4" style="font-size: 10px; font-style: italic;">
                            Note: {{ $detail->keterangan }}
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada item</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Total Section -->
        <div class="total-section">
            <div class="row">
                <span>Subtotal:</span>
                <span class="text-right">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            
            @if($transaksi->biaya_tambahan > 0)
            <div class="row">
                <span>Biaya Tambahan:</span>
                <span class="text-right">Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($transaksi->diskon > 0)
            <div class="row">
                <span>Diskon:</span>
                <span class="text-right">- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($transaksi->pajak > 0)
            <div class="row">
                <span>Pajak:</span>
                <span class="text-right">Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @php
                $grandTotal = $subtotal + $transaksi->biaya_tambahan + $transaksi->pajak - $transaksi->diskon;
            @endphp
            
            <div class="grand-total">
                TOTAL: Rp {{ number_format($grandTotal, 0, ',', '.') }}
            </div>
        </div>

        <!-- Status -->
        <div class="section">
            <div class="section-title">STATUS</div>
            <div class="text-center">
                <span class="status-badge status-{{ $transaksi->status }}">
                    {{ strtoupper($transaksi->status) }}
                </span>
                <span class="status-badge {{ $transaksi->dibayar === 'dibayar' ? 'payment-lunas' : 'payment-belum' }}">
                    {{ $transaksi->dibayar === 'dibayar' ? 'LUNAS' : 'BELUM LUNAS' }}
                </span>
            </div>
        </div>

        @if($transaksi->tanggal_bayar)
        <div class="section">
            <div class="row">
                <span>Tgl Pembayaran:</span>
                <span>{{ $transaksi->tanggal_bayar->format('d/m/Y H:i') }}</span>
            </div>
        </div>
        @endif

        <!-- Barcode simulation -->
        <div class="fake-barcode">
            <img src="{{ asset('images/barcode.png') }}" alt="barcode">
        </div>
        <div class="barcode">
            {{ $transaksi->kode_invoice }}
        </div>

        <!-- Footer -->
        <div class="footer">
            <div>~ TERIMA KASIH ~</div>
            <div>Barang yang sudah dicuci tidak dapat dikembalikan</div>
            <div>Kehilangan nota, klaim ditolak</div>
            <div>Simpan nota ini baik-baik</div>
            <br>
            <div>Dicetak: {{ now()->format('d/m/Y H:i:s') }}</div>
        </div>

        <!-- Print Button (hidden when printing) -->
        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" 
                    style="padding: 10px 20px; font-size: 14px; background: #4F46E5; color: white; border: none; border-radius: 5px; cursor: pointer;">
                🖨️ Print Nota
            </button>
            <button onclick="window.close()" 
                    style="padding: 10px 20px; font-size: 14px; background: #6B7280; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                ❌ Tutup
            </button>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            // Uncomment line below if you want auto print
            // window.print();
        }
        
        // Print function
        function printReceipt() {
            window.print();
        }
    </script>
</body>
</html>