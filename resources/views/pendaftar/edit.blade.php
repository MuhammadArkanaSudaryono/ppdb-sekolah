@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Pendaftar</h3>

    <form action="
        @if(auth()->user()->role === 'siswa')
            {{ route('siswa.pendaftar.update', $pendaftar->id) }}
        @elseif(auth()->user()->role === 'panitia')
            {{ route('panitia.pendaftar.update', $pendaftar->id) }}
        @elseif(auth()->user()->role === 'admin')
            {{ route('admin.pendaftar.update', $pendaftar->id) }}
        @endif
    "
    method="POST"
    enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ $pendaftar->nama_lengkap }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Asal Sekolah</label>
            <input type="text" name="asal_sekolah" value="{{ $pendaftar->asal_sekolah }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $pendaftar->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" value="{{ $pendaftar->no_hp }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jurusan Pilihan</label>
            <select class="form-control" name="jurusan_pilihan" required>
                <option value="PPLG" {{ $pendaftar->jurusan_pilihan == "PPLG" ? 'selected' : '' }}>PPLG</option>
                <option value="TJKT" {{ $pendaftar->jurusan_pilihan == "TJKT" ? 'selected' : '' }}>TJKT</option>
                <option value="DKV" {{ $pendaftar->jurusan_pilihan == "DKV" ? 'selected' : '' }}>DKV</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Foto</label><br>
            @if($pendaftar->foto)
                <img src="{{ asset('storage/'.$pendaftar->foto) }}" width="100" class="mb-2 img-thumbnail">
            @endif
            <input type="file" name="foto" class="form-control">
        </div>

        {{-- ADMIN ONLY --}}
        @if(auth()->user()->role === 'admin')
        <div class="mb-3">
            <label>Status</label>
            <select class="form-control" name="status">
                <option value="pending" {{ $pendaftar->status == "pending" ? 'selected' : '' }}>Pending</option>
                <option value="verifikasi" {{ $pendaftar->status == "verifikasi" ? 'selected' : '' }}>Verifikasi</option>
                <option value="diterima" {{ $pendaftar->status == "diterima" ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ $pendaftar->status == "ditolak" ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        @endif

        <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
