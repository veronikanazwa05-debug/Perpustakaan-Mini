@extends('layouts.master')
@section('title', 'Tambah Kategori')

@section('content')
<h3>Tambah Kategori</h3>
<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
