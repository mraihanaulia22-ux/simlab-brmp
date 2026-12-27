<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Aktivitas Petugas</title></head>
<body>
@include('reports.pdf._header', ['title' => 'LAPORAN AKTIVITAS PETUGAS (#7)', 'start' => $start, 'end' => $end])
<table>
    <thead>
        <tr><th>No</th><th>Nama Petugas</th><th>Role</th><th>Diterima (Loket)</th><th>Diverifikasi</th><th>Ditolak</th></tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->roleLabel() }}</td>
                <td>{{ $r->diterima_count }}</td>
                <td>{{ $r->diverifikasi_count }}</td>
                <td>{{ $r->ditolak_count }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
