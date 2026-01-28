@extends('layouts.app')

@section('content')

{{-- AOS Animation --}}
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

<style>
    /* NAVBAR TRANSPARENT -> SOLID */
    .navbar-custom {
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 999;
        padding: 16px 32px;
        transition: 0.3s;
        background: transparent;
    }
    .navbar-scrolled {
        background: #ffffff;
        box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    }

    /* HERO SECTION */
    .hero {
        padding: 140px 40px 80px;
        background: linear-gradient(to right, #f7faff, #ffffff);
    }
    .hero-title {
        font-size: 48px;
        font-weight: 800;
        line-height: 1.2;
    }

    .btn-daftar {
        background: #ffcb0f;
        padding: 12px 30px;
        font-weight: 700;
        border-radius: 10px;
    }

    /* CARD STYLE */
    .my-card {
        padding: 26px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        transition: 0.3s;
    }
    .my-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 26px rgba(0,0,0,0.12);
    }

    /* ICON */
    .card-icon {
        font-size: 42px;
        margin-bottom: 10px;
        color: #3461ff;
    }

    /* TIMELINE */
    .timeline-step {
        border-left: 4px solid #3461ff;
        padding-left: 18px;
        margin-bottom: 18px;
    }

    /* TESTIMONI */
    .testi-box {
        padding: 28px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(0,0,0,0.08);
        min-height: 180px;
    }

    /* FOOTER */
    .footer {
        padding: 40px 0;
        background: #f3f4f8;
        margin-top: 40px;
    }
</style>

{{-- NAVBAR --}}
<nav id="navbar" class="navbar navbar-expand-lg navbar-custom">
    <a class="navbar-brand fw-bold fs-4" href="/">PPDB SMK Wikra</a>
    <ul class="navbar-nav ms-auto gap-4 fw-semibold">
        <li><a href="#home" class="nav-link">Beranda</a></li>
        <li><a href="#jurusan" class="nav-link">Jurusan</a></li>
        <li><a href="#keunggulan" class="nav-link">Keunggulan</a></li>
        <li><a href="#testi" class="nav-link">Testimoni</a></li>
        <li><a href="#kontak" class="nav-link">Kontak</a></li>
        <li><a href="/login" class="nav-link">Login</a></li>
    </ul>
</nav>

{{-- HERO --}}
<section id="home" class="hero container">
    <div class="row align-items-center">
        <div class="col-md-6" data-aos="fade-right">
            <div class="hero-title">Penerimaan Peserta Didik Baru SMK Wikra</div>
            <h3 class="mt-2 fw-semibold text-primary">Tahun 2026/2027</h3>
            <p class="mt-3">
                Mulai perjalanan masa depanmu dengan pendidikan berkualitas, lingkungan disiplin, dan pembelajaran berbasis teknologi.
            </p>

            <a href="/daftar" class="btn btn-daftar mt-3">Daftar Sekarang</a>
        </div>

        <div class="col-md-6 text-center" data-aos="fade-left">
            <img src="https://spmb.smkwikrama.sch.id/assets/landing%20page/images/Gedung.jpg"
                 width="500">
        </div>
    </div>
</section>

{{-- JURUSAN --}}
<section id="jurusan" class="container mt-5">
    <h2 class="fw-bold mb-4" data-aos="fade-up">Jurusan Tersedia</h2>

    <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in">
            <div class="my-card text-center">
                <div class="card-icon">💻</div>
                <h5 class="fw-bold">PPLG</h5>
                <p>Belajar membuat aplikasi, website, dan game modern.</p>
            </div>
        </div>

        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="my-card text-center">
                <div class="card-icon">🌐</div>
                <h5 class="fw-bold">TJKT</h5>
                <p>Jaringan komputer, server, dan infrastruktur IT.</p>
            </div>
        </div>

        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="my-card text-center">
                <div class="card-icon">🎨</div>
                <h5 class="fw-bold">DKV</h5>
                <p>Desain grafis, editing, dan produksi multimedia.</p>
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN SEKOLAH --}}
<section id="keunggulan" class="container mt-5">
    <h2 class="fw-bold mb-4" data-aos="fade-up">Keunggulan Sekolah</h2>

    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-right">
            <div class="my-card">
                <h5 class="fw-bold">🏫 Fasilitas Lengkap</h5>
                <p>Lab modern, ruang nyaman, hotspot gratis, dan area belajar luas.</p>
            </div>
        </div>

        <div class="col-md-4" data-aos="fade-up">
            <div class="my-card">
                <h5 class="fw-bold">👨‍🏫 Guru Berpengalaman</h5>
                <p>Tenaga pendidik profesional dan bersertifikat industri.</p>
            </div>
        </div>

        <div class="col-md-4" data-aos="fade-left">
            <div class="my-card">
                <h5 class="fw-bold">📚 Kurikulum Berbasis Industri</h5>
                <p>Dilengkapi magang industri dan sertifikasi resmi.</p>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONI --}}
<section id="testi" class="container mt-5">
    <h2 class="fw-bold mb-4" data-aos="fade-up">Testimoni Alumni</h2>

    <div class="testi-box" data-aos="fade-up">
        <h5 class="fw-bold">Alif Rahman – Alumni 2023</h5>
        <p>
            “Sekolah ini bener-bener bikin aku berkembang.
            Dari yang gaptek jadi bisa buat aplikasi sendiri.”
        </p>
    </div>
</section>

{{-- KONTAK --}}
<section id="kontak" class="container mt-5">
    <h2 class="fw-bold mb-3" data-aos="fade-up">Kontak Kami</h2>
    <p>Alamat: Jl. Contoh Raya No. 123, Bogor</p>
    <p>Email: info@ppdb.sch.id</p>

    <iframe
        src="https://maps.google.com/maps?q=bogor&t=&z=13&ie=UTF8&iwloc=&output=embed"
        width="100%" height="280" style="border:0; border-radius:16px;"
        loading="lazy">
    </iframe>
</section>

{{-- FOOTER --}}
<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="fw-bold">Tentang Sekolah</h5>
                <p>Sekolah kejuruan dengan fokus pada teknologi dan kreativitas.</p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold">Navigasi</h5>
                <p>Beranda • Jurusan • Pendaftaran • Login</p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold">Sosial Media</h5>
                <p>Instagram • Facebook • YouTube</p>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();

    // NAVBAR SCROLL EFFECT
    document.addEventListener("scroll", () => {
        const nav = document.getElementById("navbar");
        if (window.scrollY > 60) nav.classList.add("navbar-scrolled");
        else nav.classList.remove("navbar-scrolled");
    });
</script>

@endsection
