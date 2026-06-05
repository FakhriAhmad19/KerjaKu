<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Kehadiran - KerjaKu</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #333333;
            line-height: 1.4;
            margin: 0;
            padding: 5px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .logo-text {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
        }
        .logo-sub {
            font-size: 8px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .title-text {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
            color: #1e293b;
        }
        .period-text {
            font-size: 10px;
            text-align: right;
            color: #10b981;
            font-weight: bold;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .summary-card {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 6px;
            padding: 8px;
            text-align: center;
        }
        .summary-label {
            font-size: 8px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 2px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .report-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
        }
        .report-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
        }
        .text-center {
            text-align: center;
        }
        .status-badge {
            font-weight: bold;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 8px;
            display: inline-block;
        }
        .status-hadir {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-telat {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-izin {
            background-color: #e2e8f0;
            color: #334155;
        }
        .status-alpha {
            background-color: #ffe4e6;
            color: #9f1239;
        }
        .signature-table {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-title {
            font-weight: bold;
            color: #334155;
            margin-bottom: 50px;
        }
        .signature-line {
            width: 150px;
            border-bottom: 1px solid #333333;
            margin: 0 auto 5px auto;
        }
        .signature-name {
            font-weight: bold;
            color: #0f172a;
        }
        .signature-role {
            color: #64748b;
            font-size: 8px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td>
                <span class="logo-text">KerjaKu</span><br>
                <span class="logo-sub">Sistem Manajemen Sumber Daya Manusia</span>
            </td>
            <td>
                <div class="title-text">LAPORAN REKAPITULASI KEHADIRAN</div>
                <div class="period-text">
                    @if($dateStartFormatted && $dateEndFormatted)
                        Periode: {{ $dateStartFormatted }} - {{ $dateEndFormatted }}
                    @elseif($dateStartFormatted)
                        Mulai dari: {{ $dateStartFormatted }}
                    @elseif($dateEndFormatted)
                        Hingga: {{ $dateEndFormatted }}
                    @else
                        Semua Periode
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Summary Statistics -->
    <table class="summary-table">
        <tr>
            <td style="width: 20%; padding: 0 4px;">
                <div class="summary-card">
                    <div class="summary-label">Total Data</div>
                    <div class="summary-value">{{ $summary['total'] }}</div>
                </div>
            </td>
            <td style="width: 20%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #10b981;">
                    <div class="summary-label">Hadir</div>
                    <div class="summary-value" style="color: #10b981;">{{ $summary['hadir'] }}</div>
                </div>
            </td>
            <td style="width: 20%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #f59e0b;">
                    <div class="summary-label">Terlambat</div>
                    <div class="summary-value" style="color: #f59e0b;">{{ $summary['telat'] }}</div>
                </div>
            </td>
            <td style="width: 20%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #64748b;">
                    <div class="summary-label">Izin</div>
                    <div class="summary-value" style="color: #64748b;">{{ $summary['izin'] }}</div>
                </div>
            </td>
            <td style="width: 20%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #ef4444;">
                    <div class="summary-label">Mangkir (Alpha)</div>
                    <div class="summary-value" style="color: #ef4444;">{{ $summary['alpha'] }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Report Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 10%;">NIK</th>
                <th style="width: 20%;">Nama Karyawan</th>
                <th style="width: 15%;">Departemen</th>
                <th style="width: 13%;">Jam Check In</th>
                <th style="width: 13%;">Jam Check Out</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $att)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('d-m-Y') }}</td>
                    <td class="text-center">{{ $att->employee ? $att->employee->employee_code : '-' }}</td>
                    <td>{{ $att->employee ? $att->employee->name : '-' }}</td>
                    <td>{{ $att->employee && $att->employee->department ? $att->employee->department->name : '-' }}</td>
                    <td class="text-center">{{ $att->check_in ?? '-' }}</td>
                    <td class="text-center">{{ $att->check_out ?? '-' }}</td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $att->status }}">
                            {{ strtoupper($att->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: #94a3b8; font-style: italic; padding: 20px;">
                        Tidak ada data kehadiran yang sesuai dengan kriteria filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Sign-off Block -->
    <table class="signature-table">
        <tr>
            <td class="text-center" style="width: 50%;">
                <div class="signature-title">Disiapkan Oleh,</div>
                <div class="signature-line"></div>
                <div class="signature-name">HRD Administrator</div>
                <div class="signature-role">KerjaKu HRD Department</div>
            </td>
            <td class="text-center" style="width: 50%;">
                <div class="signature-title">Disetujui Oleh,</div>
                <div class="signature-line"></div>
                <div class="signature-name">Direktur Utama</div>
                <div class="signature-role">KerjaKu Executive Board</div>
            </td>
        </tr>
    </table>

</body>
</html>
