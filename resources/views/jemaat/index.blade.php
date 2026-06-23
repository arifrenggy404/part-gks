<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jemaat - PART GKS</title>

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

        <div class="col-md-2 sidebar p-3">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-gks.png') }}" width="80">
                <h5 class="mt-2">PART GKS</h5>
            </div>

            <a href="/dashboard">Dashboard</a>

            @if(session('role') == 'admin')
                <a href="{{ route('user.index') }}">Kelola User</a>
            @endif

            <a href="{{ route('jemaat.index') }}" class="fw-bold bg-white text-success" style="background: rgba(255, 255, 255, 0.9) !important;">Data Jemaat</a>
            <a href="{{ route('pelayan-firman.index') }}">Pelayan Firman</a>
            <a href="/pendamping">Pendamping</a>
            <a href="{{ route('jadwal-part.index') }}">Jadwal PART</a>
            <a href="{{ route('profil-gereja.index') }}">
             Profil Gereja
            </a>
            <a href="{{ route('bpmj.index') }}">
            Struktur BPMJ
            </a>
            <a href="/logout">Logout</a>
        </div>

        <div class="col-md-10 p-0">

            <nav class="navbar topbar px-4">
                <div>
                    <h4 class="mb-0">Data Jemaat</h4>
                </div>
                <div>
                    <span class="fw-bold">{{ session('nama') }}</span>
                    <span class="badge bg-success">{{ ucfirst(session('role')) }}</span>
                </div>
            </nav>

            <div class="p-4">
                <div class="container-fluid px-0">

                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-12 col-md-4">
                            <h5 class="mb-0 fw-bold text-dark">Kelola Data Jemaat</h5>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-end">
                                <form action="{{ route('jemaat.index') }}" method="GET" class="d-flex m-0">
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control" placeholder="Cari NIK, nama, atau wilayah..." value="{{ request('search') }}">
                                        <button class="btn btn-outline-success" type="submit">Cari</button>
                                        @if(request('search'))
                                            <a href="{{ route('jemaat.index') }}" class="btn btn-outline-secondary">Reset</a>
                                        @endif
                                    </div>
                                </form>
                                <a href="{{ route('jemaat.cetak') }}" target="_blank" class="btn btn-danger">
                                    Cetak PDF
                                 </a>
                                <a href="{{ route('jemaat.create') }}" class="btn btn-success px-4">
                                    Tambah Jemaat
                                </a>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card shadow-sm border-0" style="border-radius: 12px;">
                        <div class="card-header bg-success text-white fw-bold py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                            Daftar Jemaat
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3" style="width: 80px;">No</th>
                                            <th>NIK</th>
                                            <th>Nama Jemaat</th>
                                            <th>Alamat</th>
                                            <th>Wilayah</th>
                                            <th class="pe-3" style="width: 180px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($jemaats as $jemaat)
                                            <tr>
                                                <td class="ps-3">
                                                    {{ ($jemaats->currentPage() - 1) * $jemaats->perPage() + $loop->iteration }}
                                                </td>
                                                <td class="text-secondary font-monospace">{{ $jemaat->nik ?? '-' }}</td>
                                                <td class="fw-semibold text-dark">{{ $jemaat->nama_jemaat }}</td>
                                                <td>{{ $jemaat->alamat }}</td>
                                                <td><span class="badge bg-secondary px-2.5 py-1.5">{{ $jemaat->wilayah }}</span></td>
                                                <td class="pe-3">
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('jemaat.edit', $jemaat->id) }}" class="btn btn-warning btn-sm fw-semibold">
                                                            Edit
                                                        </a>
                                                        <form action="{{ route('jemaat.destroy', $jemaat->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    Data Jemaat Tidak Ditemukan atau Belum Tersedia
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                        <div class="text-muted small">
                            Menampilkan {{ $jemaats->firstItem() ?? 0 }} sampai {{ $jemaats->lastItem() ?? 0 }} dari {{ $jemaats->total() }} data
                        </div>
                        <div>
                            {{ $jemaats->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>