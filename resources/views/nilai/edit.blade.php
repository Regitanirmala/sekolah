@extends('layouts.app')

@section('content')

<h2>Edit Nilai</h2>

<form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Siswa</label>
        <select name="id_siswa" class="form-control" required>
            @foreach($siswa as $s)
                <option value="{{ $s->id }}"
                    {{ $nilai->id_siswa == $s->id ? 'selected' : '' }}>
                    {{ $s->nama_siswa }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Mata Pelajaran</label>
        <select name="id_mapel" class="form-control" required>
            @foreach($mapel as $m)
                <option value="{{ $m->id }}"
                    {{ $nilai->id_mapel == $m->id ? 'selected' : '' }}>
                    {{ $m->nama_mapel }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Nilai</label>
        <input type="number" name="nilai" class="form-control"
               value="{{ $nilai->nilai }}" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection