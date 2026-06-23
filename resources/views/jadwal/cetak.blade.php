<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal PART GKS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .kop-surat {
            border-bottom: 3px double #2D5A27;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .kop-surat h2 {
            margin: 0;
            color: #2D5A27;
            font-size: 16pt;
            text-transform: uppercase;
        }
        .kop-surat p {
            margin: 4px 0 0 0;
            font-size: 10pt;
            color: #666;
        }
        .title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-data th {
            background-color: #2D5A27;
            color: white;
            font-weight: bold;
            padding: 8px;
            border: 1px solid #2D5A27;
            font-size: 10pt;
        }
        .table-data td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 10pt;
        }
        .table-data tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            font-weight: bold;
            text-transform: capitalize;
        }
        .ttd-section {
            margin-top: 40px;
            float: right;
            width: 30%;
            text-align: center;
        }
        .ttd-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>Gereja Kristen Sumba (GKS)</h2>
        <p>Sistem Informasi Pelayanan Penelaahan Alkitab Rumah Tangga (PART)</p>
    </div>

    <div class="title">LAPORAN JADWAL PART</div>
    
    <p style="font-size: 9pt;">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>

    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 25%;">Hari & Tanggal</th>
                <th style="width: 20%;">Jemaat</th>
                <th style="width: 20%;">Pelayan Firman</th>
                <th style="width: 20%;">Pendamping</th>
                <th style="width: 10%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $jadwal)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $jadwal->hari }}, {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $jadwal->jemaat->nama_jemaat ?? '-' }}</td>
                    <td>{{ $jadwal->pelayanFirman->nama ?? '-' }}</td>
                    <td>{{ $jadwal->pendamping->nama ?? '-' }}</td>
                    <td class="text-center"><span class="badge">{{ $jadwal->status }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data jadwal tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd-section">
        <p>Sumba, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <p><strong>BPMJ GKS</strong></p>
        <div class="ttd-space"></div>
        <p>____________________</p>
        <p>Sekretaris</p>
    </div>

</body>
</html>