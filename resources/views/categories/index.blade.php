@extends('layouts.master')
@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Daftar Kategori</h3>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<table class="table table-bordered bg-white">
    <tr><th>#</th><th>Nama</th><th>Aksi</th></tr>
    @forelse($categories as $category)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $category->name }}</td>
        <td>
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus kategori ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="3" class="text-center">Belum ada kategori</td></tr>
    @endforelse
</table>
@endsection
