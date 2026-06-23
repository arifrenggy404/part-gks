<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Gereja</title>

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
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.15);
        }

        .sidebar .active{
            background:white;
            color:#2D5A27;
            font-weight:bold;
        }

        .topbar{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .card-custom{
            border:none;
            border-radius:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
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

            <a href="{{ route('profil-gereja.index') }}"
               class="active">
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
                        Profil Gereja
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

                @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

                @endif

                <div class="card card-custom">

                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

                        <h5 class="mb-0">
                            Data Profil Gereja
                        </h5>

                        <a href="{{ route('profil-gereja.create') }}"
                           class="btn btn-light">

                            + Tambah Profil

                        </a>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th width="60">No</th>
                                        <th width="120">Foto</th>
                                        <th>Nama Gereja</th>
                                        <th>Alamat</th>
                                        <th width="180">Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                @forelse($profils as $profil)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>

                                            @if($profil->foto_gereja)

                                            <img src="{{ asset('storage/'.$profil->foto_gereja) }}"
                                                 width="80"
                                                 class="rounded">

                                            @else

                                            <span class="text-muted">
                                                Tidak ada foto
                                            </span>

                                            @endif

                                        </td>

                                        <td>
                                            {{ $profil->nama_gereja }}
                                        </td>

                                        <td>
                                            {{ $profil->alamat }}
                                        </td>

                                        <td>

                                            <a href="{{ route('profil-gereja.edit',$profil->id) }}"
                                               class="btn btn-warning btn-sm">

                                                Edit

                                            </a>

                                            <form action="{{ route('profil-gereja.destroy',$profil->id) }}"
                                                  method="POST"
                                                  class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus data ini?')">

                                                    Hapus

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="5"
                                            class="text-center">

                                            Belum ada data Profil Gereja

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

</body>
</html>