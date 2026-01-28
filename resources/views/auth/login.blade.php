@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4" style="width: 420px; border-radius: 18px;" data-aos="zoom-in">

        <h3 class="text-center mb-4 fw-bold">Masuk Akun</h3>
        <p class="text-center text-muted mb-3">Silakan login menggunakan email & password.</p>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control form-control-lg"
                    placeholder="contoh@gmail.com"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control form-control-lg"
                    placeholder="••••••••"
                    required>
            </div>

            <button class="btn btn-primary w-100 btn-lg mt-2">
                Login
            </button>

            <p class="text-center mt-3 text-muted">
                Belum punya akun? <a href="/daftar" class="text-primary fw-bold">Daftar PPDB</a>
            </p>
            <p class="text-center mt-3 text-muted">
                PPDB SMK Wikra@2026</a>
            </p>
        </form>
    </div>
</div>
@endsection
