<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penjadwalan PART GKS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            min-height:100vh;
            margin:0;
            background:#f4f1ea;
            overflow-x:hidden;
        }

        .login-container{
            min-height:100vh;
        }

        /* PANEL KIRI */
        .left-side{
            background:
            linear-gradient(
                rgba(45,90,39,.80),
                rgba(45,90,39,.80)
            ),
            url('{{ asset("images/Majelis.jpeg") }}');

            background-size:cover;
            background-position:center;

            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:50px;
        }

        .left-content{
            max-width:500px;
            text-align:center;
        }

        .left-content img{
            width:120px;
            margin-bottom:20px;
        }

        .left-content h1{
            font-weight:bold;
            margin-bottom:15px;
        }

        .left-content p{
            font-size:18px;
            opacity:.95;
        }

        .ayat{
            margin-top:30px;
            padding:15px;
            background:rgba(255,255,255,.15);
            border-radius:12px;
            font-style:italic;
        }

        /* PANEL KANAN */
        .right-side{
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px;
            background:#f4f1ea;
        }

        .login-card{
            width:100%;
            max-width:450px;
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,.12);
            background:white;
        }

        .card-header{
            background:#2D5A27;
            color:white;
            text-align:center;
            padding:25px;
        }

        .card-header h3{
            margin:0;
            font-weight:bold;
        }

        .card-header p{
            margin:5px 0 0;
        }

        .form-control{
            border-radius:10px;
            padding:12px;
        }

        .form-control:focus{
            border-color:#2D5A27;
            box-shadow:0 0 0 .2rem rgba(45,90,39,.15);
        }

        .btn-login{
            background:#2D5A27;
            border:none;
            color:white;
            font-weight:600;
            padding:10px;
            border-radius:10px;
        }

        .btn-login:hover{
            background:#24471f;
            color:white;
        }

        .btn-home{
            background:#e4dbc6;
            color:#333;
            border:none;
            border-radius:10px;
            padding:10px;
        }

        .btn-home:hover{
            background:#d2c5a4;
        }

        .card-footer{
            background:#fafafa;
            text-align:center;
            color:#666;
        }

        @media(max-width:992px){

            .left-side{
                display:none;
            }

            .right-side{
                min-height:100vh;
            }
        }

    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row login-container">

        <!-- BAGIAN KIRI -->
        <div class="col-lg-7 left-side">

            <div class="left-content">

                <img src="{{ asset('images/logo-gks.png') }}"
                     alt="Logo GKS">

                <h1>
                    Sistem Penjadwalan PART
                </h1>

                <h4>
                    GKS Jemaat Hibuwundu
                </h4>

                <p>
                    Sistem informasi untuk mengelola pelayanan
                    PA Rumah Tangga secara teratur,
                    merata dan terdokumentasi.
                </p>

                <div class="ayat">
                    <strong>1 Korintus 14:40</strong><br>
                    "Tetapi segala sesuatu harus berlangsung
                    dengan sopan dan teratur."
                </div>

            </div>

        </div>

        <!-- BAGIAN KANAN -->
        <div class="col-lg-5 right-side">

            <div class="login-card">

                <div class="card-header">

                    <h3>Login Sistem</h3>

                    <p>
                        Masuk ke akun Anda
                    </p>

                </div>

                <div class="card-body p-4">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="/login" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan Username"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan Password"
                                required>

                        </div>

                        <div class="d-grid mb-3">

                            <button type="submit"
                                    class="btn btn-login">

                                Login

                            </button>

                        </div>

                        <div class="d-grid">

                            <a href="/"
                               class="btn btn-home">

                                ← Kembali ke Beranda

                            </a>

                        </div>

                    </form>

                </div>

                <div class="card-footer py-3">

                    © 2026 GKS Jemaat Hibuwundu

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>