<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>

        body{
            font-family: Arial, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
            text-align:left;
        }

        th{
            background:#f2f2f2;
        }

    </style>
</head>
<body>

<h2>
    JADWAL PART GKS JEMAAT HIBUWUNDU
</h2>

<table>

    <thead>

        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jemaat</th>
            <th>Pelayan Firman</th>
            <th>Pendamping</th>
        </tr>

    </thead>

    <tbody>

        @foreach($jadwals as $jadwal)

        <tr>

            <td>
                {{ $loop->iteration }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') }}
            </td>

            <td>
                {{ $jadwal->jemaat->nama_jemaat ?? '-' }}
            </td>

            <td>
                {{ $jadwal->pelayanFirman->nama ?? '-' }}
            </td>

            <td>
                {{ $jadwal->pendamping->nama ?? '-' }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>