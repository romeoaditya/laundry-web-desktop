<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan {{ ucfirst($reportData['type']) }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        .header .periode {
            background: #f0f0f0;
            padding: 5px 15px;
            display: inline-block;
            margin-top: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .report-table th,
        .report-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .report-table th {
            background-color: #4a5568;
            color: white;
            font-weight: bold;
        }
        .report-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .report-table td:last-child,
        .report-table th:last-child {
            text-align: right;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        .stat-row {
            display: table-row;
        }
        .stat-card {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            border: 2px solid #e0e0e0;
            background: #f9f9f9;
        }
        .stat-card .value {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin: 5px 0;
        }
        .stat-card .label {
            font-size: 11px;
            color: #666;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin: 25px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 2px solid #666;
        }
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #333;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>
            <img src="{{ public_path('/images/icons/dashboard.png') }}" width="40" style="vertical-align: middle; margin-right: 2px; margin-bottom: -15px">
            Laporan {{ ucfirst($reportData['type']) }}</h1>
        <div class="subtitle">Sistem Laundry Management</div>
        <div class="periode">
            Periode: {{ $reportData['periode']['start']->format('d M Y') }} - {{ $reportData['periode']['end']->format('d M Y') }}
        </div>
    </div>

    <!-- Content berdasarkan type -->
    @if($reportData['type'] === 'dashboard')
        @include('laporan.pdf-partials.dashboard', ['data' => $reportData['data']])
    @elseif($reportData['type'] === 'transaksi')
        @include('laporan.pdf-partials.transaksi', ['data' => $reportData['data']])
    @elseif($reportData['type'] === 'keuangan')
        @include('laporan.pdf-partials.keuangan', ['data' => $reportData['data']])
    @elseif($reportData['type'] === 'pelanggan')
        @include('laporan.pdf-partials.pelanggan', ['data' => $reportData['data']])
    @elseif($reportData['type'] === 'operasional')
        @include('laporan.pdf-partials.operasional', ['data' => $reportData['data']])
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Generated on {{ now()->format('d M Y H:i:s') }}</p>
        <p>© {{ date('Y') }} CleanWave Management. All rights reserved.</p>
    </div>
</body>
</html>