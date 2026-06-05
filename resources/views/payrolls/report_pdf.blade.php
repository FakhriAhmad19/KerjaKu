<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Payroll - KerjaKu</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9px;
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
            font-size: 12px;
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
        .text-right {
            text-align: right;
        }
        .status-badge {
            font-weight: bold;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 7px;
            display: inline-block;
        }
        .status-paid {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-draft {
            background-color: #fef3c7;
            color: #92400e;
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
                <div class="title-text">LAPORAN REKAPITULASI PENGGAJIAN (PAYROLL)</div>
                <div class="period-text">
                    @if($periodFormatted)
                        Periode: {{ $periodFormatted }}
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
            <td style="width: 25%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #64748b;">
                    <div class="summary-label">Total Gaji Pokok</div>
                    <div class="summary-value">Rp {{ number_format($summary['total_basic'], 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width: 25%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #3b82f6;">
                    <div class="summary-label">Total Tunjangan</div>
                    <div class="summary-value" style="color: #2563eb;">Rp {{ number_format($summary['total_allowances'], 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width: 25%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #ef4444;">
                    <div class="summary-label">Total Potongan</div>
                    <div class="summary-value" style="color: #dc2626;">Rp {{ number_format($summary['total_deductions'], 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width: 25%; padding: 0 4px;">
                <div class="summary-card" style="border-left: 3px solid #10b981; background-color: #ecfdf5;">
                    <div class="summary-label">Total Gaji Bersih</div>
                    <div class="summary-value" style="color: #059669;">Rp {{ number_format($summary['total_net'], 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Report Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 8%;">Periode</th>
                <th style="width: 10%;">NIK</th>
                <th style="width: 18%;">Nama Karyawan</th>
                <th style="width: 12%;">Departemen</th>
                <th style="width: 12%;">Gaji Pokok</th>
                <th style="width: 10%;">Tunjangan</th>
                <th style="width: 10%;">Potongan</th>
                <th style="width: 10%;">Gaji Bersih</th>
                <th style="width: 6%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payrolls as $index => $payroll)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $payroll->period }}</td>
                    <td class="text-center">{{ $payroll->employee ? $payroll->employee->employee_code : '-' }}</td>
                    <td>{{ $payroll->employee ? $payroll->employee->name : '-' }}</td>
                    <td>{{ $payroll->employee && $payroll->employee->department ? $payroll->employee->department->name : '-' }}</td>
                    <td class="text-right">Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($payroll->allowances, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</td>
                    <td class="text-right" style="font-weight: bold; color: #0f172a;">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $payroll->status }}">
                            {{ strtoupper($payroll->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="color: #94a3b8; font-style: italic; padding: 20px;">
                        Tidak ada data payroll yang sesuai dengan kriteria filter.
                    </td>
                </tr>
            @endforelse
            @if($payrolls->isNotEmpty())
                <tr style="background-color: #f8fafc; font-weight: bold;">
                    <td colspan="5" class="text-right">TOTAL KESELURUHANN:</td>
                    <td class="text-right">Rp {{ number_format($summary['total_basic'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($summary['total_allowances'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($summary['total_deductions'], 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #059669;">Rp {{ number_format($summary['total_net'], 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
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
