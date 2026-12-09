@extends('layouts.master')
@section('title', 'Daftar Buku')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Daftar Buku</h3>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    @endif
</div>

<form class="mb-3">
    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul...">
</form>

<table class="table table-bordered bg-white">
    <tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
    @forelse($books as $book)
    <tr>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author }}</td>
        <td>{{ $book->category->name }}</td>
        <td>{{ $book->stock }}</td>
        <td>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            @else
                <form action="{{ route('loans.store') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                    <button class="btn btn-sm btn-success" @disabled($book->stock < 1)>Pinjam</button>
                </form>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center">Belum ada buku</td></tr>
    @endforelse
</table>
{{ $books->links() }}
@endsection
