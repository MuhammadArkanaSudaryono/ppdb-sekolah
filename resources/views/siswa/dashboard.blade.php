@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold mb-4">Dashboard Siswa</h2>

    <nav id="navbar" class="navbar navbar-expand-lg navbar-custom">
        <ul class="navbar-nav ms-auto gap-4 fw-semibold">
            <li><a href="/logout" class="nav-link">Logout</a></li>
        </ul>
    </nav>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="fade-up">
                <h5>Status Pendaftaran</h5>
                <p class="text-muted mb-1">Cek status berkas & seleksi</p>
                <a href="/siswa/pendaftar" class="btn btn-primary mt-2">Lihat Status</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="fade-up" data-aos-delay="150">
                <h5>Lengkapi Berkas</h5>
                <p class="text-muted mb-1">Unggah dokumen persyaratan</p>
                <a href="#" class="btn btn-primary mt-2">Unggah</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="fade-up" data-aos-delay="300">
                <h5>Pengumuman</h5>
                <p class="text-muted mb-1">Hasil akhir seleksi</p>
                <a href="#" class="btn btn-primary mt-2">Lihat</a>
            </div>
        </div>

    </div>

</div>
@endsection
