@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Trash Data Pendaftar</h3>

    <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NISN</th>
                <th>Dihapus Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftar as $p)
                <tr>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->nisn }}</td>
                    <td>{{ $p->deleted_at }}</td>
                    <td>
                        <form action="{{ route('admin.pendaftar.restore', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Restore</button>
                        </form>

                        <form action="{{ route('admin.pendaftar.force', $p->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus permanen?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Trash kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
