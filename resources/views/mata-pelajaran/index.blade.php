@extends('layouts.app')

@section('content')

<h2>Data Mata Pelajaran</h2>

<a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary mb-3">
    Tambah Data
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Mapel</th>
            <th>Guru</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($mapel as $m)
            <tr>
                <td>{{ $m->kode_mapel ?? '-' }}</td>
                <td>{{ $m->nama_mapel }}</td>
                <td>
                    {{ $m->guru->nama_guru ?? '-' }}
                </td>
                <td>
                    <a href="#" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">
                    Belum ada data
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection