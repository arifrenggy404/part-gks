<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengurus BPMJ</title>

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
                        Tambah Pengurus BPMJ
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

                @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

                @endif

                <div class="card card-custom">

                    <div class="card-header bg-success text-white">

                        Form Tambah Pengurus BPMJ

                    </div>

                    <div class="card-body">

                        <form action="{{ route('bpmj.store') }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Pengurus
                                </label>

                                <input type="text"
                                       name="nama"
                                       class="form-control"
                                       required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Jabatan
                                </label>

                                <select name="jabatan"
                                        class="form-control"
                                        required>

                                    <option value="">
                                        -- Pilih Jabatan --
                                    </option>

                                    <option value="Ketua BPMJ">
                                        Ketua BPMJ
                                    </option>

                                    <option value="Wakil Ketua BPMJ">
                                        Wakil Ketua BPMJ
                                    </option>

                                    <option value="Sekretaris">
                                        Sekretaris1
                                    </option>

                                    <option value="Sekretaris">
                                        Sekretaris2
                                    </option>

                                    <option value="Bendahara">
                                        Bendahara
                                    </option>

                                    <option value="Kaum Awam">
                                        Kaum Awam
                                    </option>

                                    <option value="Guru Injil">
                                        Guru Injil
                                    </option>

                                    <option value="Anggota">
                                        Anggota
                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Foto Pengurus
                                </label>

                                <input type="file"
                                       name="foto"
                                       class="form-control">

                            </div>

                            <button type="submit"
                                    class="btn btn-success">

                                Simpan

                            </button>

                            <a href="{{ route('bpmj.index') }}"
                               class="btn btn-secondary">

                                Kembali

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>