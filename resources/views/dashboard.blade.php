<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PART GKS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f1ea;
        }

        .sidebar{
            background:#2D5A27;
            min-height:100vh;
            color:white;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:12px 15px;
            border-radius:8px;
            margin-bottom:5px;
            transition:.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.15);
        }

        .topbar{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .card-stat{
            border:none;
            border-radius:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .card-stat h2{
            color:#2D5A27;
            font-weight:bold;
        }

        .welcome-card{
            background:#2D5A27;
            color:white;
            border:none;
            border-radius:15px;
        }

    </style>
</head>
<body>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">

            <div class="text-center mb-4">

                <img src="{{ asset('images/logo-gks.png') }}"
                     width="80">

                <h5 class="mt-2">
                    PART GKS
                </h5>

            </div>

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            @if(session('role') == 'admin')

            <a href="{{ route('user.index') }}">
                Kelola User
            </a>

            @endif

            <a href="{{ route('jemaat.index') }}">
                Data Jemaat
            </a>

            <a href="{{ route('pelayan-firman.index') }}">
                Pelayan Firman
            </a>

            <a href="{{ route('pendamping.index') }}">
                Pendamping
            </a>

            <a href="{{ route('jadwal-part.index') }}">
                Jadwal PART
            </a>

            <a href="{{ route('profil-gereja.index') }}">
             Profil Gereja
            </a>

            <a href="{{ route('bpmj.index') }}">
            Struktur BPMJ
            </a>

            <a href="/logout">
                Logout
            </a>

        </div>

        <!-- Content -->
        <div class="col-md-10 p-0">

            <!-- Topbar -->
            <nav class="navbar topbar px-4">

                <div>
                    <h4 class="mb-0">
                        Dashboard
                    </h4>
                </div>

                <div>

                    <span class="fw-bold">
                        {{ session('nama') }}
                    </span>

                    <span class="badge bg-success">
                        {{ ucfirst(session('role')) }}
                    </span>

                </div>

            </nav>

            <div class="p-4">

                <!-- Welcome -->
                <div class="card welcome-card mb-4">

                    <div class="card-body">

                        <h3>
                            Selamat Datang,
                            {{ session('nama') }}
                        </h3>

                        <p class="mb-0">
                            Sistem Penjadwalan PART GKS Jemaat Hibuwundu
                        </p>

                    </div>

                </div>

                <!-- Statistik -->
                <div class="row">

                    @if(session('role') == 'admin')

                    <div class="col-md-2 mb-3">

                        <div class="card card-stat">

                            <div class="card-body text-center">

                                <h2>
                                    {{ $jumlahUser ?? 0 }}
                                </h2>

                                <p>Total User</p>

                            </div>

                        </div>

                    </div>

                    @endif

                    <div class="col-md-2 mb-3">

                        <div class="card card-stat">

                            <div class="card-body text-center">

                                <h2>
                                    {{ $jumlahJemaat ?? 0 }}
                                </h2>

                                <p>Total Jemaat</p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-2 mb-3">

                        <div class="card card-stat">

                            <div class="card-body text-center">

                                <h2>
                                    {{ $jumlahPelayan ?? 0 }}
                                </h2>

                                <p>Pelayan Firman</p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-2 mb-3">

                        <div class="card card-stat">

                            <div class="card-body text-center">

                                <h2>
                                    {{ $jumlahPendamping ?? 0 }}
                                </h2>

                                <p>Pendamping</p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-2 mb-3">

                        <div class="card card-stat">

                            <div class="card-body text-center">

                                <h2>
                                    {{ $jumlahJadwal ?? 0 }}
                                </h2>

                                <p>Jadwal PART</p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Jadwal PART -->
                <div class="card mt-4">

                    <div class="card-header bg-success text-white">
                        Jadwal PART Minggu Berjalan
                    </div>

                    <div class="card-body">

                        <!-- Filter -->
                        <form method="GET" action="{{ route('dashboard') }}">

                            <div class="row mb-3">

                                <div class="col-md-3">

                                    <label class="form-label">
                                        Tanggal
                                    </label>

                                    <input type="date"
                                           name="tanggal"
                                           class="form-control"
                                           value="{{ request('tanggal') }}">

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label">
                                        Nama Jemaat
                                    </label>

                                    <input type="text"
                                           name="jemaat"
                                           class="form-control"
                                           placeholder="Cari jemaat..."
                                           value="{{ request('jemaat') }}">

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label">
                                        Pelayan Firman
                                    </label>

                                    <input type="text"
                                           name="pelayan"
                                           class="form-control"
                                           placeholder="Cari pelayan..."
                                           value="{{ request('pelayan') }}">

                                </div>

                                <div class="col-md-3 d-flex align-items-end">

                                    <button type="submit"
                                            class="btn btn-success me-2">
                                        Cari
                                    </button>

                                    <a href="{{ route('dashboard') }}"
                                       class="btn btn-secondary">
                                        Reset
                                    </a>

                                </div>

                            </div>

                        </form>

                        <!-- Tabel -->
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="table-light">

                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jemaat</th>
                                        <th>Pelayan Firman</th>
                                        <th>Pendamping</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($jadwalTerbaru as $jadwal)

                                    <tr>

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

                                    @empty

                                    <tr>

                                        <td colspan="4"
                                            class="text-center">

                                            Belum ada jadwal PART

                                        </td>

                                    </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <div class="text-end">

                            <small class="text-muted">
                                Menampilkan 6 jadwal terbaru
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>