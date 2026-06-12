@extends('layouts.app')

@section('title', 'Login Admin')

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
                            <h2 class="font-display text-white mb-3">Panel Admin</h2>
                            <p class="opacity-75 small">Kelola produk, kategori, dan pesanan A3 Meuble.</p>
                        </div>
                    </div>
                    <div class="col-md-7 login-form">
                        <h2 class="font-display mb-1">Login Administrator</h2>
                        <p class="text-muted small mb-4">Khusus admin — bukan untuk pelanggan</p>
                        <form method="POST" action="{{ route('admin.login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-medium">Email Admin</label>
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
                            <button type="submit" class="btn btn-a3-primary btn-lg w-100 mb-3">Masuk Admin</button>
                            <p class="text-center small text-muted mb-0">
                                Belanja sebagai pelanggan? <a href="{{ route('login') }}">Login di sini</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
