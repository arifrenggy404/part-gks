<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - PART GKS</title>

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
                <a href="{{ route('user.index') }}" class="fw-bold bg-white text-success" style="background: rgba(255, 255, 255, 0.9) !important;">Kelola User</a>
            @endif

            <a href="{{ route('jemaat.index') }}">Data Jemaat</a>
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
                    <h4 class="mb-0">Kelola User</h4>
                </div>
                <div>
                    <span class="fw-bold">{{ session('nama') }}</span>
                    <span class="badge bg-success">{{ ucfirst(session('role')) }}</span>
                </div>
            </nav>

            <div class="p-4">
                <div class="container-fluid px-0">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold text-dark">Daftar Akun Pengguna</h5>
                        <a href="{{ route('user.create') }}" class="btn btn-success px-4">
                            + Tambah User
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card shadow-sm border-0" style="border-radius: 12px;">
                        <div class="card-header text-white fw-bold py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px; background-color: #2D5A27 !important;">
                            Daftar User
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3" style="width: 80px;">No</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th class="pe-3" style="width: 180px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $user)
                                            <tr>
                                                <td class="ps-3">{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-dark">{{ $user->username }}</td>
                                                <td>
                                                    @if($user->role == 'admin')
                                                        <span class="badge bg-danger px-2.5 py-1.5">Admin</span>
                                                    @else
                                                        <span class="badge bg-primary px-2.5 py-1.5">Sekretaris</span>
                                                    @endif
                                                </td>
                                                <td class="pe-3">
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm fw-semibold">
                                                            Edit
                                                        </a>
                                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    Belum ada data user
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