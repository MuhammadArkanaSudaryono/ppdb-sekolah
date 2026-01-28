@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Detail Pendaftar</h3>

        <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">Kembali</a>

        <div class="card p-3">
            <div class="row">

                <div class="col-md-4 text-center">
                    @if ($pendaftar->bukti_transfer)
                        <img src="{{ asset('storage/' . $pendaftar->bukti_transfer) }}" width="200" class="img-thumbnail">
                    @else
                        <p><i>Belum upload bukti transfer</i></p>
                    @endif

                </div>

                <div class="col-md-8">
                    <table class="table">
                        <tr>
                            <th>Nama Lengkap</th>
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
                            <th>Alamat</th>
                            <td>{{ $pendaftar->alamat }}</td>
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
                            <td><span class="badge bg-primary">{{ ucfirst($pendaftar->status) }}</span></td>
                        </tr>
                    </table>
                </div>

            </div>

            <hr>

            <h5>Berkas Pendaftar:</h5>

            @if ($pendaftar->berkas->count() > 0)
                <ul>
                    @foreach ($pendaftar->berkas as $berkas)
                        <li>
                            <a href="{{ asset('storage/' . $pendaftar->foto) }}" target="_blank">
                                {{ $berkas->nama_berkas }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p><i>Belum ada berkas yang diupload.</i></p>
            @endif

        </div>
    </div>
@endsection
