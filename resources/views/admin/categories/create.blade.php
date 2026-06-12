@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<h1 class="h3 mb-4">Tambah Kategori</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            @include('admin.categories._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
