<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $payroll->employee->name }} - {{ $payroll->period }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333333;
            line-height: 1.5;
            margin: 0;
            padding: 10px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
        }
        .logo-sub {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .title-text {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            color: #1e293b;
        }
        .period-text {
            font-size: 12px;
            text-align: right;
            color: #10b981;
            font-weight: bold;
        }
        .meta-table {
            width: 100%;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }
        .meta-label {
            font-weight: bold;
            color: #94a3b8;
            width: 120px;
        }
        .meta-value {
            font-weight: bold;
            color: #334155;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .details-table td {
            vertical-align: top;
            width: 50%;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin: 5px;
        }
        .card-header {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
            font-size: 11px;
            padding: 8px 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card-body {
            padding: 12px;
            min-height: 120px;
        }
        .item-row {
            width: 100%;
            margin-bottom: 8px;
        }
        .item-name {
            color: #64748b;
            font-weight: 500;
        }
        .item-amount {
            text-align: right;
            font-weight: bold;
            color: #334155;
            width: 60%;
        }
        .item-amount-deduction {
            text-align: right;
            font-weight: bold;
            color: #e11d48;
            width: 60%;
        }
        .card-footer-earning {
            background-color: #ecfdf5;
            color: #065f46;
            font-weight: bold;
            padding: 10px 12px;
            font-size: 11px;
            border-top: 1px solid #e2e8f0;
        }
        .card-footer-deduction {
            background-color: #fff1f2;
            color: #9f1239;
            font-weight: bold;
            padding: 10px 12px;
            font-size: 11px;
            border-top: 1px solid #e2e8f0;
        }
        .summary-table {
            width: 100%;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
        }
        .net-salary-label {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }
        .net-salary-val {
            font-size: 18px;
            font-weight: 800;
            color: #10b981;
            text-align: right;
        }
        .footer-note {
            font-size: 10px;
            color: #94a3b8;
            text-align: center;
            border-top: 1px dashed #cbd5e1;
            padding-top: 15px;
            margin-top: 40px;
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
                <div class="title-text">SLIP GAJI RESMI</div>
                <div class="period-text">Periode: {{ \Carbon\Carbon::parse($payroll->period . '-01')->translatedFormat('F Y') }}</div>
            </td>
        </tr>
    </table>

    <!-- Meta Details -->
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nama Karyawan</td>
            <td class="meta-value">: {{ $payroll->employee->name }}</td>
            <td class="meta-label">Departemen</td>
            <td class="meta-value">: {{ $payroll->employee->department ? $payroll->employee->department->name : '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">NIK Karyawan</td>
            <td class="meta-value">: {{ $payroll->employee->employee_code }}</td>
            <td class="meta-label">Jabatan</td>
            <td class="meta-value">: {{ $payroll->employee->position ? $payroll->employee->position->name : '-' }}</td>
        </tr>
    </table>

    <!-- Earnings & Deductions -->
    <table class="details-table" style="width: 100%; border-spacing: 10px;">
        <tr>
            <!-- Earnings -->
            <td style="width: 50%;">
                <div class="card">
                    <div class="card-header">A. Penerimaan (Earnings)</div>
                    <div class="card-body">
                        <table width="100%">
                            <tr>
                                <td class="item-name">Gaji Pokok</td>
                                <td class="item-amount">Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}</td>
                            </tr>
                            @php
                                $allowances = $payroll->details->where('type', 'allowance');
                            @endphp
                            @foreach($allowances as $detail)
                                <tr>
                                    <td class="item-name" style="padding-top: 6px; border-top: 1px solid #f1f5f9;">{{ $detail->name }}</td>
                                    <td class="item-amount" style="padding-top: 6px; border-top: 1px solid #f1f5f9;">Rp {{ number_format($detail->amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="card-footer-earning">
                        <table width="100%">
                            <tr>
                                <td>Subtotal Penerimaan</td>
                                <td style="text-align: right;">Rp {{ number_format($payroll->basic_salary + $payroll->allowances, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>

            <!-- Deductions -->
            <td style="width: 50%;">
                <div class="card">
                    <div class="card-header">B. Potongan (Deductions)</div>
                    <div class="card-body">
                        <table width="100%">
                            @php
                                $deductions = $payroll->details->where('type', 'deduction');
                            @endphp
                            @forelse($deductions as $detail)
                                <tr>
                                    <td class="item-name" style="{{ !$loop->first ? 'padding-top: 6px; border-top: 1px solid #f1f5f9;' : '' }}">{{ $detail->name }}</td>
                                    <td class="item-amount-deduction" style="{{ !$loop->first ? 'padding-top: 6px; border-top: 1px solid #f1f5f9;' : '' }}">Rp {{ number_format($detail->amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" style="text-align: center; color: #94a3b8; font-style: italic; padding-top: 25px;">
                                        Tidak ada potongan gaji pada bulan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </table>
                    </div>
                    <div class="card-footer-deduction">
                        <table width="100%">
                            <tr>
                                <td>Subtotal Potongan</td>
                                <td style="text-align: right;">Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Net Salary -->
    <table class="summary-table">
        <tr>
            <td class="net-salary-label">TOTAL GAJI BERSIH (NET TAKE HOME PAY)</td>
            <td class="net-salary-val">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</td>
        </tr>
    </table>

    <!-- Footer Note -->
    <div class="footer-note">
        Dokumen ini diterbitkan secara elektronik oleh Sistem HRD KerjaKu.<br>
        Seluruh informasi di dalamnya bersifat rahasia.
    </div>

</body>
</html>
