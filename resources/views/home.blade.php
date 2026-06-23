<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjadwalan PART GKS Jemaat Hibuwundu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

    body{
        background:#f4f1ea;
        padding-top:80px;
    }
    .navbar-custom{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 999;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    padding: 10px 0;
}

.navbar-brand{
    color:#2D5A27 !important;
}

.navbar-nav .nav-link{
    color:#2D5A27 !important;
    font-weight:500;
    padding:8px 14px;
    border-radius:20px;
    transition:0.3s;
}

.navbar-nav .nav-link:hover{
    background:#e8f3ea;
}

.navbar-nav .nav-link.active{
    background:#2D5A27;
    color:white !important;
}

.btn-login{
    background:#2D5A27;
    color:white;
    border-radius:25px;
    font-weight:500;
    transition:0.3s;
}

.btn-login:hover{
    background:#24471f;
    transform: translateY(-2px);
}

    .hero{
        background:
        linear-gradient(
            rgba(45,90,39,.75),
            rgba(45,90,39,.75)
        ),
        url('{{ asset("images/Latar Header.jpg") }}');

        background-size:cover;
        background-position:center;
        color:white;
        padding:160px 0;
    }

    .card-hover{
        transition:.3s;
    }

    .card-hover:hover{
        transform:translateY(-5px);
    }

    .stat-number{
        color:#2D5A27;
        font-size:48px;
        font-weight:bold;
    }

    .section-title{
        color:#2D5A27;
        font-weight:bold;
    }

.rounded-circle {
    border: 3px solid #2D5A27;
}

    .card{
        border-radius:15px;
    }

    footer{
        background:#2D5A27;
        color:white;
        margin-top:60px;
        padding:30px 0;
    }

    html{
    scroll-behavior:smooth;
    scroll-padding-top: 90px;
}

#profil, #jadwal {
    padding-top: 40px;
}

.hero{
    padding-top: 120px;
    padding-bottom: 160px;
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand d-flex align-items-center" href="#home">
            <img src="{{ asset('images/logo-gks.png') }}"
                 width="42"
                 class="me-2 rounded-circle">
            <div>
                <div style="font-weight:700; font-size:16px;">PART GKS</div>
                <small style="font-size:12px;">Jemaat Hibuwundu</small>
            </div>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#profil">Profil dan BPMJ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#jadwal">Jadwal</a>
                </li>

                <!-- LOGIN BUTTON -->
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a href="/login" class="btn btn-login px-4">
                        Login
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<section id="home" class="hero">

<div class="container text-center">

    <h1 class="display-3 fw-bold">
        Sistem Penjadwalan PART
    </h1>

    <h3>
        GKS Jemaat Hibuwundu
    </h3>

    <p class="lead mt-3">
        Mengelola pelayanan PA Rumah Tangga secara teratur,
        merata dan terdokumentasi.
    </p>
</div>

</section>

<div class="container mt-5" id="profil">

    <div class="row g-4">

        <!-- PROFIL GEREJA (KIRI) -->
        <div class="col-md-6">

            <div class="card border-0 shadow h-100">

                <div class="card-body">

                    <h3 class="section-title mb-3">
                        Profil Gereja
                    </h3>

                    @if($profil)
                        <img src="{{ asset('storage/'.$profil->foto_gereja) }}"
                             class="img-fluid rounded mb-3"
                             style="max-height:250px; object-fit:cover;">

                             <h5>Sejarah Gereja</h5>
                        <p>
                            {{ $profil->sejarah }}
                        </p>

                        <ul class="list-unstyled">
                            <li><strong>Nama Gereja:</strong> {{ $profil->nama_gereja }}</li>
                            <li><strong>Alamat:</strong> {{ $profil->alamat }}</li>
                            <li><strong>Visi:</strong> {{ $profil->visi }}</li>
                            <li><strong>Misi:</strong> {{ $profil->misi }}</li>
                        </ul>
                    @else
                        <p>Data profil belum tersedia.</p>
                    @endif

                </div>

            </div>

        </div>

        <!-- BPMJ (KANAN) -->
        <div class="col-md-6">

            <div class="card border-0 shadow h-100">

                <div class="card-body">

                    <h3 class="section-title mb-3">
                        Struktur BPMJ
                    </h3>

                    <div class="text-center">

                        @foreach($bpmj as $item)

                            <div class="mb-4">

                                <img src="{{ asset('storage/'.$item->foto) }}"
                                     class="rounded-circle mb-2"
                                     width="90"
                                     height="90"
                                     style="object-fit:cover;">

                                <h6 class="mb-0">
                                    {{ $item->nama }}
                                </h6>

                                <small class="text-muted">
                                    {{ $item->jabatan }}
                                </small>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="container mt-5">


<div class="row text-center g-4">

    <div class="col-md-4">

        <div class="card border-0 shadow-sm card-hover">

            <div class="card-body">

                <div class="stat-number">
                    {{ $jumlahJemaat }}
                </div>

                <h5>Total Jemaat</h5>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow-sm card-hover">

            <div class="card-body">

                <div class="stat-number">
                    {{ $jumlahPelayan }}
                </div>

                <h5>Pelayan Firman</h5>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow-sm card-hover">

            <div class="card-body">

                <div class="stat-number">
                    {{ $jumlahJadwal }}
                </div>

                <h5>Jadwal PART</h5>

            </div>

        </div>

    </div>

</div>

</div>

<div class="container mt-5">

<div class="card border-0 shadow">

    <div class="card-body">

        <h3 class="section-title">
            Tentang Sistem
        </h3>

        <p>
            Sistem Penjadwalan PART membantu sekretaris gereja
            mengatur pelayanan PA Rumah Tangga secara lebih teratur,
            merata dan terdokumentasi.
        </p>

    </div>

</div>

</div>

<div class="container mt-5" id="jadwal">

<div class="card border-0 shadow mb-4">

    <div class="card-header text-white"
         style="background:#2D5A27;">

        Filter Jadwal

    </div>

    <div class="card-body">

        <form method="GET" action="/">

            <div class="row g-3">

                <div class="col-md-3">

                    <label>Tanggal</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ request('tanggal') }}">

                </div>

                <div class="col-md-4">

                    <label>Nama Jemaat</label>

                    <input type="text"
                           name="jemaat"
                           class="form-control"
                           value="{{ request('jemaat') }}">

                </div>

                <div class="col-md-3">

                    <label>Nama Pelayan</label>

                    <input type="text"
                           name="pelayan"
                           class="form-control"
                           value="{{ request('pelayan') }}">

                </div>

                <div class="col-md-2 d-flex align-items-end">

                    <button class="btn btn-success me-2">
                        Cari
                    </button>

                    <a href="/"
                       class="btn btn-secondary">

                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="card border-0 shadow">

    <div class="card-header text-white"
         style="background:#2D5A27;">

        Jadwal PART Terbaru

    </div>

    <div class="card-body">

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

                @forelse($jadwals as $jadwal)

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

                    <td colspan="4" class="text-center">
                        Belum ada jadwal tersedia
                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $jadwals->links() }}
        </div>

    </div>

</div>

</div>

<footer>
<div class="container text-center">

    <h5>GKS Jemaat Hibuwundu</h5>

    <p>
        Sistem Penjadwalan PA Rumah Tangga (PART)
    </p>

    <small>
        © 2026 Semua Hak Dilindungi
    </small>

</div>

</footer>
<script>
document.querySelector('a[href="#home"]').addEventListener("click", function(e){
    e.preventDefault();

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

    // opsional: update URL tanpa loncat
    history.pushState(null, null, "#home");
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
