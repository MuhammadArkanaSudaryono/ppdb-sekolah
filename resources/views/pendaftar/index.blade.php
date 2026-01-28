@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        @php
            $role = auth()->check() ? auth()->user()->role : null;
            if ($role === 'admin') {
                $prefix = '/admin';
            } elseif ($role === 'panitia') {
                $prefix = '/panitia';
            } else {
                $prefix = '/siswa';
            }
        @endphp

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Pendaftar</h3>

            @if (auth()->check() && auth()->user()->role === 'siswa')
                @if ($pendaftar->count() === 0)
                    <a href="{{ url('/siswa/pendaftar/create') }}" class="btn btn-primary">Tambah Data</a>
                @endif
            @endif

            @if ($role === 'admin')
                <div class="btn-group" role="group">
                    <a href="{{ route($role . '.pendaftar.export.excel') }}" class="btn btn-success btn-sm">
                        Export Excel
                    </a>
                    <a href="{{ route($role . '.pendaftar.export.pdf') }}" class="btn btn-danger btn-sm">
                        Export PDF
                    </a>
                    <a href="{{ route($role . '.pendaftar.trash') }}" class="btn btn-dark btn-sm">
                        Lihat Trash
                    </a>
                </div>
            @elseif ($role === 'panitia')
                <div class="btn-group" role="group">
                    <a href="{{ route($role . '.pendaftar.export.excel') }}" class="btn btn-success btn-sm">
                        Export Excel
                    </a>
                    <a href="{{ route($role . '.pendaftar.export.pdf') }}" class="btn btn-danger btn-sm">
                        Export PDF
                    </a>
                </div>
            @endif
        </div>

        @php
            $role = auth()->check() ? auth()->user()->role : null;
            if ($role === 'admin') {
                $prefix = '/admin';
            } elseif ($role === 'panitia') {
                $prefix = '/panitia';
            } else {
                $prefix = '/siswa';
            }
        @endphp

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Asal Sekolah</th>
                        <th>No HP</th>
                        <th>Jurusan</th>
                        <th>Status</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse ($pendaftar as $p)
                        @if ($role !== 'siswa' || $p->user_id === auth()->id())
                            <tr>
                                <td>{{ $p->nama_lengkap }}</td>
                                <td>{{ $p->nisn }}</td>
                                <td>{{ $p->asal_sekolah }}</td>
                                <td>{{ $p->no_hp }}</td>
                                <td>{{ $p->jurusan_pilihan }}</td>
                                <td>
                                    @if ($p->status === 'pending')
                                        <span class="badge bg-secondary">Pending</span>
                                    @elseif($p->status === 'verifikasi')
                                        <span class="badge bg-info">Diverifikasi</span>
                                    @elseif($p->status === 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif($p->status === 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($role === 'siswa')
                                        <a href="{{ route('siswa.pendaftar.show') }}" class="btn btn-sm btn-info">Lihat</a>
                                    @else
                                        <a href="{{ url($prefix . '/pendaftar/' . $p->id) }}"
                                            class="btn btn-sm btn-info">Lihat</a>
                                    @endif

                                    @if ($role === 'admin' || $role === 'panitia' || ($role === 'siswa' && $p->user_id === auth()->id()))
                                        <a href="{{ url($prefix . '/pendaftar/' . $p->id . '/edit') }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                    @endif

                                    @if ($role === 'admin')
                                        <form action="{{ url('/admin/pendaftar/' . $p->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus data pendaftar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data.</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
@endsection
