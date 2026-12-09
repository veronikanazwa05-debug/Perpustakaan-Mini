@extends('layouts.master')
@section('title', 'Edit Buku')

@section('content')
<h3>Edit Buku</h3>
<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select">
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $book->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $book->title) }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Penulis</label>
        <input type="text" name="author" value="{{ old('author', $book->author) }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control">{{ old('description', $book->description) }}</textarea>
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
