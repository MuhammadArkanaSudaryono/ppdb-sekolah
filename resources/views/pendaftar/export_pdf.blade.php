<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pendaftar</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>DATA PENDAFTAR PPDB</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NISN</th>
            <th>Asal Sekolah</th>
            <th>No HP</th>
            <th>Jurusan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pendaftar as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nama_lengkap }}</td>
                <td>{{ $p->nisn }}</td>
                <td>{{ $p->asal_sekolah }}</td>
                <td>{{ $p->no_hp }}</td>
                <td>{{ $p->jurusan_pilihan }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
