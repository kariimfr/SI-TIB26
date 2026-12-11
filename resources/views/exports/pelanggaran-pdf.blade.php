<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Pelanggaran</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 5px;
        }

        p {
            color: #64748b;
            margin: 0 0 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #eff6ff;
        }
    </style>
</head>

<body>
    <h1>Laporan Pelanggaran Siswa</h1>
    <p>Dicetak pada {{ $tanggalCetak }}</p>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Siswa</th>
                <th>Jenis Pelanggaran</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Poin</th>
                <th>Status</th>
                <th>Pelapor</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['no'] }}</td>
                    <td>{{ $row['nama_siswa'] }}</td>
                    <td>{{ $row['jenis_pelanggaran'] }}</td>
                    <td>{{ $row['tanggal_kejadian'] }}</td>
                    <td>{{ $row['lokasi'] }}</td>
                    <td>{{ $row['poin'] }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td>{{ $row['pelapor'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada laporan untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
