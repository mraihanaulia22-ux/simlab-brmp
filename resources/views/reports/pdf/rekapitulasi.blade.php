<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Rekapitulasi Sampel</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN REKAPITULASI SAMPEL (#2)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr><th>No</th><th>Kode</th><th>Jenis Sampel</th><th>Total Sampel (Item)</th><th>Total Jumlah Wadah/Unit</th></tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->code }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->total_samples }}</td>
                <td>{{ $r->total_quantity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
