@extends('layouts.master')
@section('title', 'Riwayat Saya')

@section('content')
<h3>Riwayat Peminjaman Saya</h3>
<table class="table table-bordered bg-white">
    <tr><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th></tr>
    @forelse($loans as $loan)
    <tr>
        <td>{{ $loan->book->title }}</td>
        <td>{{ $loan->loan_date }}</td>
        <td>{{ $loan->due_date }}</td>
        <td>{{ $loan->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}</td>
    </tr>
    @empty
    <tr><td colspan="4" class="text-center">Belum ada peminjaman</td></tr>
    @endforelse
</table>
@endsection
