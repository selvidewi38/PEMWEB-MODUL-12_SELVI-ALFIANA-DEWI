<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">PT. Rangga</span>
        </div>
    </nav>

    <!-- Form Tambah Pegawai -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <strong>Tambah Karyawan Baru</strong>
                    </div>

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan:</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('pegawai.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text"
                                       name="nama"
                                       class="form-control"
                                       placeholder="Ex: Budi Santoso"
                                       value="{{ old('nama') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Posisi / Jabatan</label>
                                <select name="posisi" class="form-select">
                                    <option value="">Pilih Posisi</option>
                                    <option value="Project Manager" {{ old('posisi') == 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                                    <option value="Programmer" {{ old('posisi') == 'Programmer' ? 'selected' : '' }}>Programmer</option>
                                    <option value="IT Support" {{ old('posisi') == 'IT Support' ? 'selected' : '' }}>IT Support</option>
                                    <option value="Staff Administrasi" {{ old('posisi') == 'Staff Administrasi' ? 'selected' : '' }}>Staff Administrasi</option>
                                    <option value="HRD" {{ old('posisi') == 'HRD' ? 'selected' : '' }}>HRD</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gaji (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                           name="gaji"
                                           class="form-control"
                                           placeholder="Ex: 5000000"
                                           value="{{ old('gaji') }}">
                                </div>
                                <small class="text-muted">
                                    Masukkan angka saja tanpa titik atau koma.
                                </small>
                            </div>

                            <div class="text-end">
                                <a href="{{ route('pegawai.index') }}"
                                   class="btn btn-secondary btn-sm">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary btn-sm">
                                    Simpan Data
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
