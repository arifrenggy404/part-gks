<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal PART - PART GKS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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

        /* Penyesuaian boks Select2 dengan gaya Bootstrap 5 agar rapi */
        .select2-container--default .select2-selection--single {
            height: 40px !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 6px !important;
            display: flex;
            align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #212529 !important;
            padding-left: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }
        .select2-dropdown {
            border: 1px solid #dee2e6 !important;
            border-radius: 6px !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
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

            <a href="{{ route('jemaat.index') }}">Data Jemaat</a>
            <a href="{{ route('pelayan-firman.index') }}">Pelayan Firman</a>
            <a href="/pendamping">Pendamping</a>
            <a href="{{ route('jadwal-part.index') }}" class="fw-bold bg-white text-success" style="background: rgba(255, 255, 255, 0.9) !important;">Jadwal PART</a>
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
                    <h4 class="mb-0">Jadwal PART</h4>
                </div>
                <div>
                    <span class="fw-bold">{{ session('nama') }}</span>
                    <span class="badge bg-success">{{ ucfirst(session('role')) }}</span>
                </div>
            </nav>

            <div class="p-4">
                <div class="container-fluid px-0" style="max-width: 800px; margin: 0 auto;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold text-dark">Form Ubah Jadwal PART</h5>
                        <a href="{{ route('jadwal-part.index') }}" class="btn btn-secondary px-3">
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
                            Edit Jadwal PART
                        </div>

                        <div class="card-body p-4">
                            <form action="{{ route('jadwal-part.update', $jadwalPart->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Tanggal PART</label>
                                    <input type="date"
                                           name="tanggal"
                                           class="form-control"
                                           style="height: 40px;"
                                           value="{{ old('tanggal', $jadwalPart->tanggal) }}"
                                           required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Jemaat</label>
                                    <select name="jemaat_id" class="form-select select-cari" required>
                                        <option value=""></option>
                                        @foreach($jemaats as $jemaat)
                                            <option value="{{ $jemaat->id }}" {{ old('jemaat_id', $jadwalPart->jemaat_id) == $jemaat->id ? 'selected' : '' }}>
                                                {{ $jemaat->nama_jemaat }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Pelayan Firman</label>
                                    <select name="pelayan_firman_id" class="form-select select-cari" required>
                                        <option value=""></option>
                                        @foreach($pelayanFirmans as $pelayan)
                                            <option value="{{ $pelayan->id }}" {{ old('pelayan_firman_id', $jadwalPart->pelayan_firman_id) == $pelayan->id ? 'selected' : '' }}>
                                                {{ $pelayan->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Pendamping</label>
                                    <select name="pendamping_id" class="form-select select-cari" required>
                                        <option value=""></option>
                                        @foreach($pendampings as $pendamping)
                                            <option value="{{ $pendamping->id }}" {{ old('pendamping_id', $jadwalPart->pendamping_id) == $pendamping->id ? 'selected' : '' }}>
                                                {{ $pendamping->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select name="status" class="form-select" style="height: 40px;" required>
                                        <option value="terjadwal" {{ old('status', $jadwalPart->status) == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                        <option value="selesai" {{ old('status', $jadwalPart->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </div>

                                <div class="d-flex gap-2 justify-content-end mt-4">
                                    <a href="{{ route('jadwal-part.index') }}" class="btn btn-light px-4">Batal</a>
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

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Mengaktifkan fitur pencarian inisial ketik untuk dropdown edit
        $('.select-cari').select2({
            placeholder: "Ketik inisial untuk mencari...",
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return "Nama tidak ditemukan";
                }
            }
        });
    });
</script>

</body>
</html>