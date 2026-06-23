<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jadwal PART - PART GKS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f1ea;
        }

        .sidebar {
            background: #2D5A27;
            min-height: 100vh;
            color: white;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .topbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-3">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-gks.png') }}" width="80">
                <h5 class="mt-2">PART GKS</h5>
            </div>

            <a href="/dashboard">Dashboard</a>

            @if(session('role') == 'admin')
                <a href="{{ route('user.index') }}">Kelola User</a>
            @endif

            <a href="{{ route('jemaat.index') }}">Data Jemaat</a>
            <a href="{{ route('pelayan-firman.index') }}">Pelayan Firman</a>
            <a href="/pendamping">Pendamping</a>

            <a href="{{ route('jadwal-part.index') }}"
               class="fw-bold bg-white text-success"
               style="background: rgba(255, 255, 255, 0.9) !important;">
                Jadwal PART
            </a>

            <a href="{{ route('profil-gereja.index') }}">Profil Gereja</a>
            <a href="{{ route('bpmj.index') }}">Struktur BPMJ</a>
            <a href="/logout">Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-0">

            <nav class="navbar topbar px-4">
                <div>
                    <h4 class="mb-0">Data Jadwal PART</h4>
                </div>
                <div>
                    <span class="fw-bold">{{ session('nama') }}</span>
                    <span class="badge bg-success">{{ ucfirst(session('role')) }}</span>
                </div>
            </nav>

            <div class="p-4">

                <div class="container-fluid px-0">

                    <!-- HEADER -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold text-dark">Kelola Informasi Jadwal</h5>
                        <a href="{{ route('jadwal-part.cetak') }}"
                        target="_blank"
                        class="btn btn-danger">
                        Cetak PDF
                        </a>
                        <a href="{{ route('jadwal-part.create') }}" class="btn btn-success px-4">
                            Tambah Jadwal
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- 🔥 SEARCH FILTER -->
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body">

                            <form method="GET" action="{{ route('jadwal-part.index') }}">

                                <div class="row g-2">

                                    <div class="col-md-3">
                                        <input type="date"
                                               name="tanggal"
                                               class="form-control"
                                               value="{{ request('tanggal') }}">
                                    </div>

                                    <div class="col-md-3">
                                        <input type="text"
                                               name="jemaat"
                                               class="form-control"
                                               placeholder="Nama Jemaat"
                                               value="{{ request('jemaat') }}">
                                    </div>

                                    <div class="col-md-3">
                                        <input type="text"
                                               name="pelayan"
                                               class="form-control"
                                               placeholder="Pelayan Firman"
                                               value="{{ request('pelayan') }}">
                                    </div>

                                    <div class="col-md-3 d-flex gap-2">

                                        <button class="btn btn-success w-100">
                                            Cari
                                        </button>

                                        <a href="{{ route('jadwal-part.index') }}"
                                           class="btn btn-secondary w-100">
                                            Reset
                                        </a>

                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>

                    <!-- TABLE -->
                    <div class="card shadow-sm border-0" style="border-radius: 12px;">

                        <div class="card-header bg-success text-white fw-bold py-3"
                             style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                            Daftar Jadwal PART
                        </div>

                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table class="table table-striped mb-0">

                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">No</th>
                                            <th>Tanggal</th>
                                            <th>Jemaat</th>
                                            <th>Pelayan Firman</th>
                                            <th>Pendamping</th>
                                            <th>Status</th>
                                            <th class="pe-3">Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                    @forelse($jadwals as $jadwal)

                                        <tr>
                                            <td class="ps-3">{{ $loop->iteration }}</td>

                                            <td class="fw-semibold">
                                                {{ $jadwal->hari }},
                                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') }}
                                            </td>

                                            <td>{{ $jadwal->jemaat->nama_jemaat ?? '-' }}</td>
                                            <td>{{ $jadwal->pelayanFirman->nama ?? '-' }}</td>
                                            <td>{{ $jadwal->pendamping->nama ?? '-' }}</td>

                                            <td>
                                                @if($jadwal->status == 'terjadwal')
                                                    <span class="badge bg-warning text-dark">Terjadwal</span>
                                                @else
                                                    <span class="badge bg-success">Selesai</span>
                                                @endif
                                            </td>

                                            <td class="pe-3">
                                                <div class="d-flex gap-2">

                                                    <a href="{{ route('jadwal-part.edit', $jadwal->id) }}"
                                                       class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('jadwal-part.destroy', $jadwal->id) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm"
                                                                onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                            Hapus
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                Belum ada data jadwal PART
                                            </td>
                                        </tr>

                                    @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>