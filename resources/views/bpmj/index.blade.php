<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur BPMJ</title>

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

        .foto-bpmj{
            width:70px;
            height:70px;
            border-radius:50%;
            object-fit:cover;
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

            <a href="{{ route('bpmj.index') }}"
               class="active">
                Struktur BPMJ
            </a>

            <a href="/logout">
                Logout
            </a>

        </div>

        <!-- Content -->
        <div class="col-md-10 p-0">

            <nav class="navbar topbar px-4">

                <div>
                    <h4 class="mb-0">
                        Struktur BPMJ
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
                            Data Struktur BPMJ
                        </h5>

                        <a href="{{ route('bpmj.create') }}"
                           class="btn btn-light">

                            + Tambah Pengurus

                        </a>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th width="180">Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                @forelse($bpmjs as $bpmj)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>

                                        @if($bpmj->foto)

                                        <img src="{{ asset('storage/'.$bpmj->foto) }}"
                                             class="foto-bpmj">

                                        @else

                                        <span class="text-muted">
                                            Tidak ada foto
                                        </span>

                                        @endif

                                    </td>

                                    <td>
                                        {{ $bpmj->nama }}
                                    </td>

                                    <td>
                                        {{ $bpmj->jabatan }}
                                    </td>

                                    <td>

                                        <a href="{{ route('bpmj.edit',$bpmj->id) }}"
                                           class="btn btn-warning btn-sm">

                                            Edit

                                        </a>

                                        <form action="{{ route('bpmj.destroy',$bpmj->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus data?')">

                                                Hapus

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                                @empty

                                <tr>

                                    <td colspan="6"
                                        class="text-center">

                                        Belum ada data BPMJ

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