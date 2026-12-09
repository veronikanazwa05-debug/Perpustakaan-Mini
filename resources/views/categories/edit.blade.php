@extends('layouts.master')
@section('title', 'Edit Kategori')

@section('content')
<h3>Edit Kategori</h3>
<form action="{{ route('categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control">
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
