@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-1">Halo, {{ auth()->user()->name }}</h3>
<p class="text-muted">Login sebagai {{ auth()->user()->role === 'admin' ? 'Admin' : 'Anggota' }}</p>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="fs-2">{{ $totalBooks }}</div><div>Jumlah Buku</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="fs-2">{{ $totalCategories }}</div><div>Jumlah Kategori</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="fs-2">{{ $totalLoans }}</div>
            <div>{{ auth()->user()->role === 'admin' ? 'Total Peminjaman' : 'Peminjaman Saya' }}</div>
        </div></div>
    </div>
</div>
@endsection
