@extends('layouts.app')

@section('content')

    <h2>Data Guru</h2>

    <a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($guru as $g)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $g->nama_guru }}</td>
                    <td>{{ $g->no_hp }}</td>

                    <td>
                        <a href="{{ route('guru.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('guru.destroy', $g->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>

@endsection