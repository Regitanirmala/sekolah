<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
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

<!-- Hero -->
<div class="container mt-5">
    <div class="p-5 text-center bg-light rounded shadow-sm">
        <h1 class="display-5 fw-bold">Selamat Datang</h1>
        <p class="lead">
            Sistem Informasi Sekolah berbasis Laravel
        </p>
        <a href="/siswa" class="btn btn-primary btn-lg">
            Mulai Kelola Data
        </a>
    </div>
</div>

<!-- Menu -->
<div class="container mt-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>👨‍🎓 Data Siswa</h5>
                    <p>Kelola data siswa sekolah.</p>
                    <a href="/siswa" class="btn btn-primary">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>🏫 Data Kelas</h5>
                    <p>Kelola data kelas dan jurusan.</p>
                    <a href="/kelas" class="btn btn-success">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>👨‍🏫 Data Guru</h5>
                    <p>Kelola data guru pengajar.</p>
                    <a href="/guru" class="btn btn-warning">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>📚 Mata Pelajaran</h5>
                    <p>Kelola data mata pelajaran.</p>
                    <a href="/mata-pelajaran" class="btn btn-info">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>📝 Data Nilai</h5>
                    <p>Kelola nilai siswa.</p>
                    <a href="/nilai" class="btn btn-danger">
                        Buka
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    © 2026 Sistem Informasi Sekolah
</footer>

</body>
</html>