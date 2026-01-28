@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Status Pendaftaran Kamu</h3>
    <a href="{{ url('/siswa/dashboard') }}" class="btn btn-secondary mb-3">Kembali</a>

    @if($pendaftar)
        <div class="card p-3">
            <table class="table">
                <tr>
                    <th>Nama</th>
                    <td>{{ $pendaftar->nama_lengkap }}</td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td>{{ $pendaftar->nisn }}</td>
                </tr>
                <tr>
                    <th>Asal Sekolah</th>
                    <td>{{ $pendaftar->asal_sekolah }}</td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td>{{ $pendaftar->no_hp }}</td>
                </tr>
                <tr>
                    <th>Jurusan Pilihan</th>
                    <td>{{ $pendaftar->jurusan_pilihan }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-primary">{{ ucfirst($pendaftar->status) }}</span>
                    </td>
                </tr>
            </table>

            <a href="{{ route('siswa.pendaftar.show') }}" class="btn btn-info">Lihat Detail</a>
        </div>

    @else
        <div class="alert alert-warning">
            Kamu belum mengisi formulir pendaftaran.
        </div>
        <a href="{{ url('/siswa/pendaftar/create') }}" class="btn btn-primary">Isi Formulir</a>
    @endif

</div>
@endsection
