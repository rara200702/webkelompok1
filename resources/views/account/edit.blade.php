@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="font-display mb-0">Profil Saya</h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="p-4 rounded-3" style="background:#fff;border:1px solid var(--a3-sand);">
                <form action="{{ route('account.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        <div class="form-text">Email tidak dapat diubah.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-a3-gold">Simpan Perubahan</button>
                        <a href="{{ route('checkout.index') }}" class="btn btn-a3-outline">Ke Checkout</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
