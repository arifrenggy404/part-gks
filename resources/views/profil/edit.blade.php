<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Gereja</title>

```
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
```

</head>
<body>

<div class="container-fluid">

```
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

        <nav class="navbar topbar px-4">

            <div>
                <h4 class="mb-0">
                    Edit Profil Gereja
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

                <div class="card-header bg-warning">

                    Form Edit Profil Gereja

                </div>

                <div class="card-body">

                    <form action="{{ route('profil-gereja.update',$profil->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Gereja
                            </label>

                            <input type="text"
                                   name="nama_gereja"
                                   class="form-control"
                                   value="{{ $profil->nama_gereja }}"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Alamat
                            </label>

                            <textarea name="alamat"
                                      rows="3"
                                      class="form-control">{{ $profil->alamat }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Sejarah Gereja
                            </label>

                            <textarea name="sejarah"
                                      rows="6"
                                      class="form-control"
                                      required>{{ $profil->sejarah }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Visi
                            </label>

                            <textarea name="visi"
                                      rows="4"
                                      class="form-control"
                                      required>{{ $profil->visi }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Misi
                            </label>

                            <textarea name="misi"
                                      rows="5"
                                      class="form-control"
                                      required>{{ $profil->misi }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Foto Gereja
                            </label>

                            <input type="file"
                                   name="foto_gereja"
                                   class="form-control">

                        </div>

                        @if($profil->foto_gereja)

                        <div class="mb-3">

                            <label class="form-label">
                                Foto Saat Ini
                            </label>

                            <br>

                            <img src="{{ asset('storage/'.$profil->foto_gereja) }}"
                                 width="150"
                                 class="img-thumbnail">

                        </div>

                        @endif

                        <button type="submit"
                                class="btn btn-warning">

                            Update

                        </button>

                        <a href="{{ route('profil-gereja.index') }}"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
```

</div>

</body>
</html>
