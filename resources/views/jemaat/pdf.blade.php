<!DOCTYPE html>
<html>
<head>
    <title>Data Jemaat</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
        }

        h2{
            text-align:center;
        }
    </style>
</head>
<body>

<h2>DATA JEMAAT PART GKS HIBUWUNDU</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Jemaat</th>
            <th>Alamat</th>
            <th>Wilayah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jemaats as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nik }}</td>
            <td>{{ $item->nama_jemaat }}</td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->wilayah }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>