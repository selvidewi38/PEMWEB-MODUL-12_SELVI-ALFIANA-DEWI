<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai</title>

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

    <!-- Konten -->
    <div class="container mt-4">

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Daftar Karyawan</strong>

                <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm">
                    Tambah
                </a>
            </div>

            <div class="card-body">
                <table class="table table-striped table-bordered mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Posisi</th>
                            <th>Gaji</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pegawais as $pegawai)
                            <tr>
                                <td>{{ $pegawai->id }}</td>
                                <td>{{ $pegawai->nama }}</td>
                                <td>{{ $pegawai->posisi }}</td>
                                <td>Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('pegawai.show', $pegawai->id) }}"
                                       class="btn btn-info btn-sm">Detail</a>

                                    <a href="{{ route('pegawai.edit', $pegawai->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('pegawai.destroy', $pegawai->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No data available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
