@extends('layouts.app')

@section('content')

<h2>Tambah Nilai</h2>

<form action="{{ route('nilai.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Siswa</label>
        <select name="id_siswa" class="form-control" required>
            <option value="">Pilih Siswa</option>
            @foreach($siswa as $s)
                <option value="{{ $s->id }}">{{ $s->nama_siswa }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Mata Pelajaran</label>
        <select name="id_mapel" class="form-control" required>
            <option value="">Pilih Mapel</option>
            @foreach($mapel as $m)
                <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Nilai</label>
        <input type="number" name="nilai" class="form-control" required>
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

@endsection