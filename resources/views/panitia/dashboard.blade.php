@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold mb-4">Dashboard Panitia</h2>

    <nav id="navbar" class="navbar navbar-expand-lg navbar-custom">
        <ul class="navbar-nav ms-auto gap-4 fw-semibold">
            <li><a href="/logout" class="nav-link">Logout</a></li>
        </ul>
    </nav>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="fade-right">
                <h5>Data Pendaftar</h5>
                <p class="text-muted">Lihat & verifikasi data siswa</p>
                <a href="/panitia/pendaftar" class="btn btn-success mt-2">Kelola</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="fade-right" data-aos-delay="200">
                <h5>Berkas Masuk</h5>
                <p class="text-muted">Cek dokumen siswa</p>
                <a href="/panitia/berkas" class="btn btn-success mt-2">Periksa</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="fade-right" data-aos-delay="400">
                <h5>Seleksi</h5>
                <p class="text-muted">Penilaian & hasil akhir</p>
                <a href="/panitia/seleksi" class="btn btn-success mt-2">Mulai</a>
            </div>
        </div>

    </div>

</div>
@endsection
