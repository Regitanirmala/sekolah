<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Pelajaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Tambah Mata Pelajaran</h2>

    <form action="{{ route('mata-pelajaran.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" class="form-control">
        </div>

        <div class="mb-3">
            <label>Nama Guru</label>
            <input type="text" name="nama_guru" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>

</body>
</html>