<nav class="navbar navbar-expand navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Perpustakaan Mini</a>
    <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Buku</a></li>
        @if(auth()->user()->role === 'admin')
            <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Kategori</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.loans') }}">Data Peminjaman</a></li>
        @else
            <li class="nav-item"><a class="nav-link" href="{{ route('loans.mine') }}">Riwayat Saya</a></li>
        @endif
    </ul>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-sm btn-outline-light">Logout ({{ auth()->user()->name }})</button>
    </form>
</nav>
