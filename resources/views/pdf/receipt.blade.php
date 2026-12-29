{{-- Template PDF Laporan #8 (FM 8.2.1 - DPA): Data Permintaan Analisis & Bukti Penerimaan Sampel --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>FM 8.2.1-DPA - {{ $registration->registration_number }}</title>
    <style>
        @page { margin: 18px 22px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #0f172a; line-height: 1.35; }
        table { width: 100%; border-collapse: collapse; }
        .doc-header td { border: 1px solid #0f172a; padding: 4px 6px; vertical-align: middle; }
        .doc-title { background: #0f172a; color: #ffffff; text-align: center; font-weight: bold; font-size: 11px; letter-spacing: 0.5px; padding: 5px; margin: 10px 0 8px; }
        .meta td { border: 1px solid #334155; padding: 4px 6px; vertical-align: top; }
        .meta td.label { background: #f8fafc; font-weight: bold; width: 145px; }
        .items { margin-top: 10px; }
        .items th, .items td { border: 1px solid #334155; padding: 4px 5px; vertical-align: top; text-align: left; }
        .items th { background: #e2e8f0; font-size: 8.5px; text-transform: uppercase; }
        .admin-box { margin-top: 12px; width: 100%; }
        .admin-box td { padding: 3px 4px; vertical-align: top; }
        .sign-box { width: 100%; margin-top: 24px; }
        .sign-box td { width: 50%; text-align: center; vertical-align: top; }
        .sig-img { height: 50px; margin: 4px 0; }
        .muted { color: #475569; font-size: 8px; }
    </style>
</head>
<body>
    <!-- Header Dokumen Resmi FM 8.2.1 - DPA -->
    <table class="doc-header">
        <tr>
            <td rowspan="3" width="68" style="text-align:center;">
                @if(file_exists(public_path('images/logo-brmp.jpg')))
                    <img src="{{ public_path('images/logo-brmp.jpg') }}" alt="Logo BRMP" style="width:52px; height:52px; object-fit:cover;">
                @endif
            </td>
            <td rowspan="3" style="text-align:center;">
                <div style="font-size:12px; font-weight:bold; line-height:1.3;">
                    BALAI PERAKITAN DAN PENGUJIAN<br>
                    PERTANIAN LAHAN RAWA
                </div>
                <div class="muted" style="margin-top:2px;">Laboratorium Pengujian Terpadu</div>
            </td>
            <td width="78" style="font-weight:bold; background:#f8fafc;">No. Dokumen</td>
            <td width="95"><strong>FM 8.2.1 - DPA</strong></td>
        </tr>
        <tr>
            <td style="font-weight:bold; background:#f8fafc;">Tanggal</td>
            <td>30 April 2026</td>
        </tr>
        <tr>
            <td style="font-weight:bold; background:#f8fafc;">Revisi</td>
            <td>3</td>
        </tr>
    </table>

    <div class="doc-title">DATA PERMINTAAN ANALISIS</div>

    <!-- Identitas Pelanggan & Permintaan -->
    <table class="meta">
        <tr>
            <td class="label">No. Order</td>
            <td><strong>{{ $registration->registration_number }}</strong></td>
            <td class="label" width="115">Tanggal Terima</td>
            <td width="120">{{ $registration->received_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Nama</td>
            <td>{{ $registration->customer->name }}</td>
            <td class="label">Tanggal Selesai</td>
            <td>{{ $registration->analysis_completed_at ? $registration->analysis_completed_at->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="label">Instansi</td>
            <td>{{ $registration->customer->institution ?? '-' }}</td>
            <td class="label">No. Telpon / HP</td>
            <td>{{ $registration->customer->phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td colspan="3">{{ $registration->customer->address ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Judul Penelitian / Proyek / Kegiatan</td>
            <td colspan="3">{{ $registration->project_title ?: '-' }}</td>
        </tr>
    </table>

    <!-- Daftar Sampel & Parameter Analisis yang Diminta -->
    <table class="items">
        <thead>
            <tr>
                <th width="20" style="text-align:center;">No</th>
                <th width="55">No. Lab</th>
                <th width="55">Kode Plg</th>
                <th width="48">Jenis</th>
                <th width="145">Identitas & Asal Contoh</th>
                <th width="45">Jumlah</th>
                <th>Jenis Analisis / Parameter Uji</th>
                <th width="65" style="text-align:right;">Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registration->samples as $i => $sample)
                @php
                    $detailParts = array_filter([
                        $sample->weight_grams ? 'Berat: ' . rtrim(rtrim(number_format($sample->weight_grams, 2, ',', '.'), '0'), ',') . ' g' : null,
                        $sample->packaging ? 'Kemasan: ' . $sample->packaging : null,
                        $sample->condition ? 'Kondisi: ' . $sample->condition : null,
                    ]);
                    $originParts = array_filter([
                        $sample->origin_village ? 'Ds. ' . $sample->origin_village : null,
                        $sample->origin_district ? 'Kec. ' . $sample->origin_district : null,
                        $sample->origin_regency ? 'Kab. ' . $sample->origin_regency : null,
                        $sample->origin_province,
                        $sample->origin_gps ? 'GPS: ' . $sample->origin_gps : null,
                    ]);
                @endphp
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td style="font-family:monospace;">{{ $sample->sample_code }}</td>
                    <td>{{ $sample->customer_sample_code ?: '-' }}</td>
                    <td>{{ $sample->sampleType->name }}</td>
                    <td>
                        <strong>{{ $sample->sample_name }}</strong>
                        @if(count($detailParts) > 0)
                            <div class="muted">{{ implode(' | ', $detailParts) }}</div>
                        @endif
                        @if(count($originParts) > 0)
                            <div class="muted">Asal: {{ implode(', ', $originParts) }}</div>
                        @endif
                    </td>
                    <td>{{ $sample->quantity }} {{ $sample->unit }}</td>
                    <td>
                        @foreach($sample->testTypes as $test)
                            <div>&bull; {{ $test->sort_order ? $test->sort_order . '. ' : '' }}{{ $test->name }}</div>
                        @endforeach
                    </td>
                    <td style="text-align:right;">{{ $sample->price !== null ? number_format($sample->price, 0, ',', '.') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($registration->notes)
        <div style="margin-top:6px;"><strong>Catatan:</strong> {{ $registration->notes }}</div>
    @endif

    <!-- Bagian Administrasi (Halaman 3 FM 8.2.1 - DPA) -->
    <table class="admin-box">
        <tr>
            <td width="185"><strong>Total Biaya Analisis</strong></td>
            <td width="10">:</td>
            <td><strong>Rp {{ number_format($registration->total_price, 0, ',', '.') }}</strong> ({{ $registration->paymentStatusLabel() }})</td>
        </tr>
        <tr>
            <td><strong>Tanggal Pelunasan Biaya Analisis</strong></td>
            <td>:</td>
            <td>{{ $registration->paid_at ? $registration->paid_at->format('d/m/Y') : '........................................' }} <span class="muted">(diisi oleh petugas administrasi)</span></td>
        </tr>
        <tr>
            <td><strong>Tanggal Selesai Analisis</strong></td>
            <td>:</td>
            <td>{{ $registration->analysis_completed_at ? $registration->analysis_completed_at->format('d/m/Y') : '........................................' }} <span class="muted">(diisi oleh petugas administrasi)</span></td>
        </tr>
        <tr>
            <td><strong>Tanggal Penerimaan LHU</strong></td>
            <td>:</td>
            <td>{{ $registration->lhu_received_at ? $registration->lhu_received_at->format('d/m/Y') : '........................................' }} <span class="muted">(diisi oleh petugas administrasi)</span></td>
        </tr>
    </table>

    <!-- Tanda Tangan -->
    <table class="sign-box">
        <tr>
            <td>
                <div>&nbsp;</div>
                <div><strong>Penerima,</strong></div>
                @if($registration->receiver->signature_image && file_exists(public_path($registration->receiver->signature_image)))
                    <div><img src="{{ public_path($registration->receiver->signature_image) }}" class="sig-img" alt="TTD"></div>
                @else
                    <div style="height: 58px;"></div>
                @endif
                <div><strong>( {{ $registration->receiver->name }} )</strong></div>
            </td>
            <td>
                <div>Banjarbaru, {{ $registration->received_at->format('d F Y') }}</div>
                <div><strong>Peminta Analisis,</strong></div>
                <div style="height: 58px;"></div>
                <div><strong>( {{ $registration->customer->name }} )</strong></div>
            </td>
        </tr>
    </table>
</body>
</html>
