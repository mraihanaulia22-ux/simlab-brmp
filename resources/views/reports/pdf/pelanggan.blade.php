<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Penerimaan Berdasarkan Pelanggan</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN PENERIMAAN BERDASARKAN PELANGGAN (#8)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr><th>No</th><th>Pelanggan</th><th>Instansi</th><th>Jml Registrasi</th><th>Jml Sampel</th><th>Riwayat No. Registrasi</th></tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $c)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->institution ?? '-' }}</td>
                <td>{{ $c->total_registrations }}</td>
                <td>{{ $c->total_samples }}</td>
                <td>{{ $c->registrations->pluck('registration_number')->implode(', ') ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
