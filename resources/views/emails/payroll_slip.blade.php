<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji Resmi KerjaKu</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
        }
        .header {
            background-color: #0f172a;
            padding: 32px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 8px 0 0 0;
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
        }
        .content {
            padding: 40px;
            color: #334155;
            line-height: 1.6;
        }
        .content h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .content p {
            font-size: 15px;
            margin-top: 0;
            margin-bottom: 16px;
        }
        .card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .card-row {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }
        .card-row:last-child {
            margin-bottom: 0;
        }
        .card-label {
            display: table-cell;
            font-weight: bold;
            color: #64748b;
            width: 140px;
            font-size: 13px;
        }
        .card-value {
            display: table-cell;
            font-weight: bold;
            color: #1e293b;
            font-size: 13px;
        }
        .highlight-value {
            color: #10b981;
            font-weight: 800;
            font-size: 16px;
        }
        .footer {
            background-color: #f1f5f9;
            padding: 24px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .footer a {
            color: #10b981;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>KerjaKu</h1>
            <p>Slip Gaji Elektronik Resmi</p>
        </div>

        <!-- Content -->
        <div class="content">
            <h2>Halo, {{ $payroll->employee->name }} 👋</h2>
            <p>Kami ingin menginformasikan bahwa slip gaji resmi Anda untuk periode <strong>{{ \Carbon\Carbon::parse($payroll->period . '-01')->translatedFormat('F Y') }}</strong> telah diterbitkan oleh departemen HRD.</p>
            <p>Dokumen slip gaji resmi Anda telah dilampirkan dalam email ini dalam format PDF yang aman dan ramah cetak.</p>
            
            <!-- Summary Info -->
            <div class="card">
                <div class="card-row">
                    <div class="card-label">Nama Karyawan</div>
                    <div class="card-value">{{ $payroll->employee->name }}</div>
                </div>
                <div class="card-row">
                    <div class="card-label">NIK</div>
                    <div class="card-value">{{ $payroll->employee->employee_code }}</div>
                </div>
                <div class="card-row">
                    <div class="card-label">Periode Gaji</div>
                    <div class="card-value">{{ \Carbon\Carbon::parse($payroll->period . '-01')->translatedFormat('F Y') }}</div>
                </div>
                <div class="card-row" style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed #cbd5e1;">
                    <div class="card-label" style="font-size: 14px; color: #1e293b; vertical-align: middle;">Gaji Bersih (Net)</div>
                    <div class="card-value highlight-value">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</div>
                </div>
            </div>

            <p>Silakan unduh lampiran PDF untuk melihat rincian lengkap mengenai penerimaan (gaji pokok, tunjangan, lembur) serta potongan (jika ada).</p>
            <p>Jika Anda memiliki pertanyaan lebih lanjut mengenai rincian gaji Anda, silakan hubungi tim HRD KerjaKu.</p>
            <p>Terisa kasih atas dedikasi dan kerja keras Anda!</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            Email ini dikirimkan secara otomatis oleh sistem KerjaKu.<br>
            Harap tidak membalas email ini secara langsung.<br>
            &copy; {{ date('Y') }} <a href="#">KerjaKu HR Management System</a>.
        </div>
    </div>

</body>
</html>
