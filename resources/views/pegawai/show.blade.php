<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pegawai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">PT. Rangga</span>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <strong>Detail Karyawan</strong>
                    </div>

                    <div class="card-body">

                        <table class="table table-bordered">
                            <tr>
                                <th width="35%">ID</th>
                                <td>{{ $pegawai->id }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>{{ $pegawai->nama }}</td>
                            </tr>
                            <tr>
                                <th>Posisi / Jabatan</th>
                                <td>{{ $pegawai->posisi }}</td>
                            </tr>
                            <tr>
                                <th>Gaji</th>
                                <td>Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td>
                            </tr>
                        </table>

                        <div class="text-end">
                            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary btn-sm">
                                Kembali
                            </a>

                            <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-primary btn-sm">
                                Edit Data
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
