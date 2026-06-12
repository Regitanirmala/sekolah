<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Sekolah</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/">
                Sistem Sekolah
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/siswa">Siswa</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/kelas">Kelas</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/guru">Guru</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/mata-pelajaran">Mapel</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/nilai">Nilai</a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    <div class="container mt-4 flex-grow-1">

        @yield('content')

    </div>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        © 2026 Sistem Informasi Sekolah
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>