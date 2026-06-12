<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            Sistem Informasi Sekolah
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="/siswa">Siswa</a>
            <a class="nav-link" href="/kelas">Kelas</a>
            <a class="nav-link" href="/guru">Guru</a>
            <a class="nav-link" href="/mata-pelajaran">Mapel</a>
            <a class="nav-link" href="/nilai">Nilai</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h2>Data Siswa</h2>

    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($siswa as $s)
            <tr>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama_siswa }}</td>
                <td>{{ $s->jenis_kelamin }}</td>
                <td>{{ $s->alamat }}</td>
                <td>{{ $s->no_hp }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">
                    Belum ada data
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</div>


<footer class="bg-dark text-white text-center p-3 fixed-bottom">
    © 2026 Sistem Informasi Sekolah
</footer>

</body>
</html>     