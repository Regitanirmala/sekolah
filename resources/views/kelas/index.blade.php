@extends('layouts.app')

@section('content')

<h2>Data Kelas</h2>

<a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">
    Tambah Data
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Kelas</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($kelas as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ $k->nama_kelas }}</td>
                <td>{{ $k->jurusan }}</td>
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