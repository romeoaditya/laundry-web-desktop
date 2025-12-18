<!-- Dashboard Summary PDF Version -->
<div class="stats-grid">
    <div class="stat-row">
        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
            <div class="label">
                Total Pendapatan
            </div>
            <div class="value">Rp {{ number_format($data['total_pendapatan_hari_ini'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="label">Total Transaksi</div>
            <div class="value">{{ number_format($data['total_transaksi_hari_ini']) }}</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div class="label">Transaksi Pending</div>
            <div class="value">{{ number_format($data['transaksi_pending']) }}</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <div class="label">Siap Diambil</div>
            <div class="value">{{ number_format($data['transaksi_siap_diambil']) }}</div>
        </div>
    </div>
</div>

<h2 class="section-title">
    <img src="{{ public_path('/images/icons/master-data.png') }}" width="24" style="vertical-align: middle; margin-right: 2px;">
    Data Master</h2>
<table class="report-table">
    <thead>
        <tr>
            <th style="padding: 8px 0; width: 60%;"><strong>Conversion Rate (Pending → Selesai):</strong></th>
            <th style="text-align: right; color: #4caf50; font-weight: bold;">
                @php
                    $conversionRate = $data['total_transaksi_hari_ini'] > 0 
                        ? (($data['transaksi_siap_diambil'] + ($data['total_transaksi_hari_ini'] - $data['transaksi_pending'] - $data['transaksi_siap_diambil'])) / $data['total_transaksi_hari_ini']) * 100 
                        : 0;
                @endphp
                {{ number_format($conversionRate, 1) }}%
            </th>
        </tr>
        <tr>
            <th style="padding: 8px 0;"><strong>Rata-rata Pendapatan per Transaksi:</strong></th>
            <th style="text-align: right; font-weight: bold;">
                Rp {{ $data['total_transaksi_hari_ini'] > 0 ? number_format($data['total_pendapatan_hari_ini'] / $data['total_transaksi_hari_ini'], 0, ',', '.') : 0 }}
            </th>
        </tr>
        <tr>
            <th style="padding: 8px 0;"><strong>Member Ratio:</strong></th>
            <th style="text-align: right; font-weight: bold; color: #ff9800;">
                {{ ($data['total_pelanggan'] + $data['total_member']) > 0 ? number_format(($data['total_member'] / ($data['total_pelanggan'] + $data['total_member'])) * 100, 1) : 0 }}%
            </th>
        </tr>
        <tr>
            <th style="padding: 8px 0;"><strong>Pending Work Load:</strong></th>
            <th style="text-align: right; font-weight: bold; color: {{ $data['transaksi_pending'] > 10 ? '#f44336' : '#4caf50' }};">
                {{ number_format($data['transaksi_pending']) }} transaksi
                @if($data['transaksi_pending'] > 10)
                    ⚠️ High
                @elseif($data['transaksi_pending'] > 5)
                    ⚡ Medium
                @else
                    ✅ Low
                @endif
            </th>
        </tr>
    </thead>
</table>

<!-- Business Health Score -->
<div style="margin-top: 20px; background: #e8f5e9; padding: 15px; border-radius: 5px; border-left: 5px solid #4caf50;">
    <h3 style="margin-bottom: 10px; font-size: 14px; color: #2e7d32;">🏆 Business Health Score</h3>
    @php
        $healthScore = 0;
        
        if($data['total_transaksi_hari_ini'] > 0) $healthScore += 40;
        if($data['transaksi_pending'] <= 5) $healthScore += 30;
        elseif($data['transaksi_pending'] <= 10) $healthScore += 15;
        if(($data['total_pelanggan'] + $data['total_member']) > 0) {
            $memberRatio = ($data['total_member'] / ($data['total_pelanggan'] + $data['total_member']));
            if($memberRatio >= 0.5) $healthScore += 20;
            elseif($memberRatio >= 0.3) $healthScore += 10;
        }
        if($data['transaksi_siap_diambil'] > 0) $healthScore += 10;

        if($healthScore >= 90) { $grade = 'A+'; $gradeColor = '#4caf50'; $gradeText = 'Excellent! Business berjalan sangat baik'; }
        elseif($healthScore >= 80) { $grade = 'A'; $gradeColor = '#8bc34a'; $gradeText = 'Great! Performance sangat bagus'; }
        elseif($healthScore >= 70) { $grade = 'B+'; $gradeColor = '#cddc39'; $gradeText = 'Good! Ada ruang untuk improvement'; }
        elseif($healthScore >= 60) { $grade = 'B'; $gradeColor = '#ffc107'; $gradeText = 'Fair! Perlu attention di beberapa area'; }
        else { $grade = 'C'; $gradeColor = '#ff9800'; $gradeText = 'Needs Improvement! Review operations'; }
    @endphp

    <div style="display: table; width: 100%;">
        <div style="display: table-row;">
            <div style="display: table-cell; vertical-align: middle; width: 20%; text-align: center;">
                <div style="font-size: 48px; font-weight: bold; color: {{ $gradeColor }};">{{ $grade }}</div>
            </div>
            <div style="display: table-cell; vertical-align: middle; width: 80%; padding-left: 20px;">
                <div style="margin-bottom: 5px;">
                    <strong>Overall Score:</strong> 
                    <span style="font-size: 20px; font-weight: bold; color: {{ $gradeColor }};">{{ $healthScore }}/100</span>
                </div>
                <div style="background: #e0e0e0; height: 20px; border-radius: 10px; overflow: hidden;">
                    <div style="background: {{ $gradeColor }}; height: 100%; width: {{ $healthScore }}%; transition: width 0.5s;"></div>
                </div>
                <div style="margin-top: 8px; color: #666; font-size: 11px;">
                    <em>{{ $gradeText }}</em>
                </div>
            </div>
        </div>
    </div>
</div>
