@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<h1 class="h3 mb-4">Edit Kategori</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.categories._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
