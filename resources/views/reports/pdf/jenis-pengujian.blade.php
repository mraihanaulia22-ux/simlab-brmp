<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Berdasarkan Jenis Pengujian</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN BERDASARKAN JENIS PENGUJIAN (#6)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr><th>No</th><th>Kode</th><th>Parameter / Jenis Pengujian</th><th>Satuan</th><th>Jumlah Sampel</th></tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->code }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->unit ?? '-' }}</td>
                <td>{{ $r->total_samples }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
