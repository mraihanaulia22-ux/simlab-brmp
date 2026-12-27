<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Penerimaan Sampel</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN PENERIMAAN SAMPEL (#1)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr>
            <th>No</th><th>No. Registrasi</th><th>Tgl Terima</th><th>Pelanggan</th><th>Jenis Sampel</th><th>Nama Sampel</th><th>Jumlah</th><th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->registration->registration_number }}</td>
                <td>{{ $s->registration->received_at->format('d/m/Y H:i') }}</td>
                <td>{{ $s->registration->customer->name }}</td>
                <td>{{ $s->sampleType->name }}</td>
                <td>{{ $s->sample_name }}</td>
                <td>{{ $s->quantity }} {{ $s->unit }}</td>
                <td>{{ $s->registration->receiver->name }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
