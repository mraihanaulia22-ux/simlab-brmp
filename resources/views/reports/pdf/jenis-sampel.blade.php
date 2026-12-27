<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Berdasarkan Jenis Sampel</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN BERDASARKAN JENIS SAMPEL (#5)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr><th>No</th><th>Kode</th><th>Jenis Sampel</th><th>Jumlah Sampel</th></tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->code }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->total_samples }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
