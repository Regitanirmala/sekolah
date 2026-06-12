@extends('layouts.app')

@section('content')

<h2>Data Nilai</h2>

<a href="{{ route('nilai.create') }}" class="btn btn-primary mb-3">
    Tambah Data
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Siswa</th>
            <th>Mata Pelajaran</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>
    </thead>
<tbody>
@forelse($nilai as $n)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>{{ $n->siswa->nama_siswa ?? '-' }}</td>

        <!-- INI YANG SERING ERROR -->
        <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>

        <td>{{ $n->nilai }}</td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="text-center">Belum ada data</td>
    </tr>
@endforelse
</tbody>
</table>

@endsection