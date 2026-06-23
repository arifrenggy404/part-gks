<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Jemaat - PART GKS</title>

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
                <div class="container-fluid px-0" style="max-width: 800px; margin: 0 auto;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold text-dark">Form Ubah Data Jemaat</h5>
                        <a href="{{ route('jemaat.index') }}" class="btn btn-secondary px-3">
                            Kembali
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card shadow border-0" style="border-radius: 12px;">
                        <div class="card-header text-dark fw-bold py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px; background-color: #ffc107 !important;">
                            Edit Data Jemaat
                        </div>

                        <div class="card-body p-4">
                            <form action="{{ route('jemaat.update', $jemaat->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">NIK (Nomor Induk Kependudukan)</label>
                                    <input type="text"
                                           name="nik"
                                           class="form-control"
                                           style="height: 40px;"
                                           maxlength="16"
                                           pattern="[0-9]{16}"
                                           title="NIK harus berupa 16 digit angka"
                                           placeholder="Masukkan 16 digit NIK"
                                           value="{{ old('nik', $jemaat->nik) }}"
                                           required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Nama Jemaat</label>
                                    <input type="text"
                                           name="nama_jemaat"
                                           class="form-control"
                                           style="height: 40px;"
                                           value="{{ old('nama_jemaat', $jemaat->nama_jemaat) }}"
                                           required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Alamat</label>
                                    <textarea name="alamat"
                                              class="form-control"
                                              rows="3"
                                              required>{{ old('alamat', $jemaat->alamat) }}</textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Wilayah</label>
                                    <input type="text"
                                           name="wilayah"
                                           class="form-control"
                                           style="height: 40px;"
                                           value="{{ old('wilayah', $jemaat->wilayah) }}"
                                           required>
                                </div>

                                <div class="d-flex gap-2 justify-content-end mt-4">
                                    <a href="{{ route('jemaat.index') }}" class="btn btn-light px-4">Batal</a>
                                    <button type="submit" class="btn btn-warning px-5 fw-bold text-dark">
                                        Update
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>