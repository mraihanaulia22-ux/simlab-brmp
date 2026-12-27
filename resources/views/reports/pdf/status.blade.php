<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Status Sampel</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN STATUS SAMPEL (#3)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr><th>No</th><th>No. Registrasi</th><th>Kode Sampel</th><th>Jenis & Nama Sampel</th><th>Pelanggan</th><th>Status</th></tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->registration->registration_number }}</td>
                <td>{{ $s->sample_code }}</td>
                <td>[{{ $s->sampleType->name }}] {{ $s->sample_name }}</td>
                <td>{{ $s->registration->customer->name }}</td>
                <td>{{ $s->statusLabel() }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
