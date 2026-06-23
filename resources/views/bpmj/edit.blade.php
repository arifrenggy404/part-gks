```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengurus BPMJ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f1ea;
        }

        .card-custom{
            border:none;
            border-radius:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .preview-foto{
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #ddd;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card card-custom">

                <div class="card-header bg-warning text-dark">

                    <h4 class="mb-0">
                        Edit Pengurus BPMJ
                    </h4>

                </div>

                <div class="card-body">

                    @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form action="{{ route('bpmj.update', $bpmj->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Pengurus
                            </label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ old('nama', $bpmj->nama) }}"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Jabatan
                            </label>

                            <select name="jabatan"
                                    class="form-control"
                                    required>

                                <option value="Ketua BPMJ"
                                    {{ $bpmj->jabatan == 'Ketua BPMJ' ? 'selected' : '' }}>
                                    Ketua BPMJ
                                </option>

                                <option value="Wakil Ketua BPMJ"
                                    {{ $bpmj->jabatan == 'Wakil Ketua BPMJ' ? 'selected' : '' }}>
                                    Wakil Ketua BPMJ
                                </option>

                                <option value="Sekretaris"
                                    {{ $bpmj->jabatan == 'Sekretaris' ? 'selected' : '' }}>
                                    Sekretaris
                                </option>

                                <option value="Bendahara"
                                    {{ $bpmj->jabatan == 'Bendahara' ? 'selected' : '' }}>
                                    Bendahara
                                </option>

                                <option value="Anggota"
                                    {{ $bpmj->jabatan == 'Anggota' ? 'selected' : '' }}>
                                    Anggota
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nomor HP
                            </label>

                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp', $bpmj->no_hp) }}">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Foto Saat Ini
                            </label>

                            <br>

                            @if($bpmj->foto)

                                <img src="{{ asset('storage/'.$bpmj->foto) }}"
                                     class="preview-foto">

                            @else

                                <p class="text-muted">
                                    Belum ada foto
                                </p>

                            @endif

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Ganti Foto (Opsional)
                            </label>

                            <input type="file"
                                   name="foto"
                                   class="form-control">

                        </div>

                        <button type="submit"
                                class="btn btn-warning">

                            Update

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

</body>
</html>
```
