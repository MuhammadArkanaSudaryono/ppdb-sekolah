@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold mb-4">Dashboard Admin</h2>

    <nav id="navbar" class="navbar navbar-expand-lg navbar-custom">
        <ul class="navbar-nav ms-auto gap-4 fw-semibold">
            <li><a href="/logout" class="nav-link">Logout</a></li>
        </ul>
    </nav>


    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="zoom-in">
                <h5>Manajemen Pendaftar</h5>
                <p class="text-muted">Tambah, edit, hapus data</p>
                <a href="/admin/pendaftar" class="btn btn-dark mt-2">Kelola</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="zoom-in" data-aos-delay="200">
                <h5>Manajemen Berkas</h5>
                <p class="text-muted">Lihat semua berkas siswa</p>
                <a href="/admin/berkas" class="btn btn-dark mt-2">Periksa</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4" data-aos="zoom-in" data-aos-delay="400">
                <h5>Manajemen Seleksi</h5>
                <p class="text-muted">Kontrol nilai & hasil</p>
                <a href="/admin/seleksi" class="btn btn-dark mt-2">Kelola</a>
            </div>
        </div>

    </div>

</div>
@endsection
