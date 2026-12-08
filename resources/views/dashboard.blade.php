@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    @if (auth()->user()->role == 'admin')

        {{-- DASHBOARD ADMIN --}}
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di halaman administrator perpustakaan.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="value">{{ $stats['total_buku'] }}</div>
                <div class="label">Total Buku</div>
            </div>

            <div class="stat-card">
                <div class="value">{{ $stats['total_anggota'] }}</div>
                <div class="label">Total Anggota</div>
            </div>

            <div class="stat-card">
                <div class="value">{{ $stats['peminjaman_aktif'] }}</div>
                <div class="label">Peminjaman Aktif</div>
            </div>
        </div>

        <p><a href="{{ route('loans.report') }}" class="btn">
                Lihat Laporan Peminjaman
            </a></p>
    @elseif (auth()->user()->role == 'petugas')
        {{-- DASHBOARD PETUGAS --}}
        <h1>Dashboard Petugas</h1>
        <p>Selamat datang di halaman petugas perpustakaan.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Data Peminjaman</h3>
                <p>Kelola transaksi peminjaman buku.</p>
                <a href="{{ route('loans.index') }}" class="btn">
                    Kelola Peminjaman
                </a>
            </div>

            <div class="stat-card">
                <h3>Data Pengembalian</h3>
                <p>Kelola pengembalian buku.</p>
                <a href="{{ route('returns.index') }}" class="btn">
                    Kelola Pengembalian
                </a>
            </div>
        </div>
    @elseif (auth()->user()->role == 'user')
        <h1>Dashboard Anggota</h1>
        <p>Selamat datang di perpustakaan. Berikut katalog buku yang tersedia.</p>

        <h2 style="margin-top: 24px;">Katalog Buku</h2>

        <div class="stats-grid">

            @forelse ($books as $book)
                @if ($book->stok > 0)
                    <div class="stat-card">
                        <h3>{{ $book->judul }}</h3>

                        <p>
                            <strong>Status:</strong>
                            <span class="badge">Tersedia</span>
                        </p>

                        <a href="{{ route('loans.create', ['book_id' => $book->id]) }}" class="btn">
                            Pinjam Buku
                        </a>
                    </div>
                @endif

            @empty

                <p>Belum ada buku yang tersedia.</p>
            @endforelse

        </div>

        <div style="margin-top: 24px;">
            {{ $books->links() }}
        </div>
    @else
        <h1>Role tidak dikenali</h1>

    @endif

@endsection
