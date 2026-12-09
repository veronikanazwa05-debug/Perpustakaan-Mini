@extends('layouts.master')
@section('title', 'Data Peminjaman')

@section('content')
<h3>Data Peminjaman</h3>
<table class="table table-bordered bg-white">
    <tr><th>Peminjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th>Aksi</th></tr>
    @forelse($loans as $loan)
    <tr>
        <td>{{ $loan->user->name }}</td>
        <td>{{ $loan->book->title }}</td>
        <td>{{ $loan->loan_date }}</td>
        <td>{{ $loan->due_date }}</td>
        <td>{{ $loan->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}</td>
        <td>
            @if($loan->status === 'borrowed')
            <form action="{{ route('admin.loans.return', $loan) }}" method="POST">
                @csrf
                @method('PATCH')
                <button class="btn btn-sm btn-success">Tandai Kembali</button>
            </form>
            @else
                -
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
    @endforelse
</table>
{{ $loans->links() }}
@endsection
