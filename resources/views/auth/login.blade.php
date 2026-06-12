@extends('layouts.app')

@section('title', 'Masuk Pelanggan')

@push('styles')
<meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card login-card-a3">
                <div class="row g-0">
                    <div class="col-md-5 login-side d-none d-md-flex">
                        <div>
                            <div class="brand-mark mb-3">A3</div>
                            <h2 class="font-display text-white mb-3">A3 Meuble</h2>
                            <p class="opacity-75 small">Masuk untuk checkout lebih cepat — data diri otomatis terisi.</p>
                        </div>
                    </div>
                    <div class="col-md-7 login-form">
                        <h2 class="font-display mb-1">Login Pelanggan</h2>
                        <p class="text-muted small mb-4">Masuk untuk checkout — nama &amp; kontak otomatis terisi</p>
                        <form method="POST" action="{{ route('login.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-medium">Email</label>
                                <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus style="border-radius:10px;">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" required style="border-radius:10px;">
                            </div>
                            <div class="mb-4 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                            <button type="submit" class="btn btn-a3-primary btn-lg w-100 mb-3">Masuk</button>
                            <p class="text-center small text-muted mb-1">
                                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                            </p>
                            <p class="text-center small text-muted mb-0">
                                Admin? <a href="{{ route('admin.login') }}">Login admin</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
