{{-- Template PDF Laporan #10: Bukti Penerimaan Sampel (dicetak menggunakan barryvdh/laravel-dompdf) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Penerimaan Sampel - {{ $registration->registration_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .kop { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .kop h1 { font-size: 15px; margin: 0; text-transform: uppercase; }
        .kop p { margin: 3px 0 0; font-size: 10px; color: #475569; }
        .title { text-align: center; font-size: 13px; font-weight: bold; margin-bottom: 14px; text-decoration: underline; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { padding: 3px 4px; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th, table.items td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        table.items th { background-color: #f1f5f9; font-size: 10px; }
        .sign-box { width: 100%; margin-top: 30px; }
        .sign-box td { width: 50%; text-align: center; vertical-align: top; }
        .sig-img { height: 55px; margin: 6px 0; }
    </style>
</head>
<body>
    <div class="kop">
        <table style="width:100%; border:none; margin:0;">
            <tr>
                <td style="width:60px; border:none; vertical-align:middle; text-align:left;">
                    @if(file_exists(public_path('images/logo-brmp.jpg')))
                        <img src="{{ public_path('images/logo-brmp.jpg') }}" alt="Logo BRMP" style="width:52px; height:52px; object-fit:cover; border-radius:6px;">
                    @endif
                </td>
                <td style="border:none; vertical-align:middle; text-align:center;">
                    <h1>Laboratorium Pengujian BRMP Lahan Rawa</h1>
                    <p>Sistem Informasi Penerimaan & Pengujian Sampel Laboratorium</p>
                </td>
                <td style="width:60px; border:none;"></td>
            </tr>
        </table>
    </div>

    <div class="title">BUKTI PENERIMAAN SAMPEL</div>

    <table class="meta">
        <tr>
            <td width="130"><strong>No. Order</strong></td>
            <td>: {{ $registration->registration_number }}</td>
            <td width="130"><strong>Tanggal Terima</strong></td>
            <td>: {{ $registration->received_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Nama Pelanggan</strong></td>
            <td>: {{ $registration->customer->name }}</td>
            <td><strong>Instansi</strong></td>
            <td>: {{ $registration->customer->institution ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>No. HP</strong></td>
            <td>: {{ $registration->customer->phone ?? '-' }}</td>
            <td><strong>Alamat</strong></td>
            <td>: {{ $registration->customer->address ?? '-' }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th width="22">No</th>
                <th width="65">No. Lab</th>
                <th width="70">Kode Plg</th>
                <th width="60">Jenis</th>
                <th>Identitas / Nama Sampel</th>
                <th width="55">Jumlah</th>
                <th>Parameter Uji yang Diminta</th>
                <th width="70" style="text-align:right;">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registration->samples as $i => $sample)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $sample->sample_code }}</td>
                    <td>{{ $sample->customer_sample_code ?: '-' }}</td>
                    <td>{{ $sample->sampleType->name }}</td>
                    <td>{{ $sample->sample_name }}</td>
                    <td>{{ $sample->quantity }} {{ $sample->unit }}</td>
                    <td>{{ $sample->testTypes->pluck('name')->implode(', ') }}</td>
                    <td style="text-align:right;">{{ $sample->price !== null ? 'Rp ' . number_format($sample->price, 0, ',', '.') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" style="text-align:right;">Total Biaya</th>
                <th style="text-align:right;">Rp {{ number_format($registration->total_price, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <td colspan="7" style="text-align:right; font-size:10px;">Status Pembayaran</td>
                <td style="text-align:right; font-size:10px;"><strong>{{ $registration->paymentStatusLabel() }}</strong></td>
            </tr>
        </tfoot>
    </table>

    @if($registration->notes)
        <p><strong>Catatan:</strong> {{ $registration->notes }}</p>
    @endif

    <table class="sign-box">
        <tr>
            <td>
                <div>Penyerah Sampel / Pelanggan,</div>
                <div style="height: 67px;"></div>
                <div><strong>( {{ $registration->customer->name }} )</strong></div>
            </td>
            <td>
                <div>Petugas Penerima Laboratorium,</div>
                @if($registration->receiver->signature_image && file_exists(public_path($registration->receiver->signature_image)))
                    <div><img src="{{ public_path($registration->receiver->signature_image) }}" class="sig-img" alt="TTD"></div>
                @else
                    <div style="height: 67px;"></div>
                @endif
                <div><strong>( {{ $registration->receiver->name }} )</strong></div>
            </td>
        </tr>
    </table>
</body>
</html>
