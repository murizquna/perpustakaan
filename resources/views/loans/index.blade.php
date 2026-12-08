@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <h1>Daftar Peminjaman</h1>

    {{-- Tombol tambah hanya untuk admin dan petugas --}}
    @if (in_array(auth()->user()->role, ['admin', 'petugas']))
        <p>
            <a href="{{ route('loans.create') }}" class="btn">
                + Tambah Peminjaman
            </a>
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>

                @if (auth()->user()->role !== 'user')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->member->nama ?? '-' }}</td>
                    <td>{{ $loan->user->name ?? '-' }}</td>

                    <td>
                        @foreach ($loan->loanItems as $item)
                            {{ $item->book->judul ?? '-' }}@if (!$loop->last), @endif
                        @endforeach
                    </td>

                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>{{ $loan->tanggal_kembali }}</td>

                    <td>
                        @if ($loan->status === 'dikembalikan')
                            <span class="badge-status badge-success">
                                {{ ucfirst($loan->status) }}
                            </span>
                        @elseif ($loan->status === 'dipinjam')
                            <span class="badge-status badge-warning">
                                {{ ucfirst($loan->status) }}
                            </span>
                        @elseif ($loan->status === 'terlambat')
                            <span class="badge-status badge-danger">
                                {{ ucfirst($loan->status) }}
                            </span>
                        @endif
                    </td>

                    {{-- Aksi hanya untuk admin dan petugas --}}
                    @if (auth()->user()->role !== 'user')
                        <td>
                            @if ($loan->status === 'dipinjam')
                                <form action="{{ route('loans.kembalikan', $loan->id) }}"
                                      method="POST"
                                      style="display: inline;">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="btn btn-success">
                                        Kembalikan
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('loans.show', $loan->id) }}">
                                Detail
                            </a>
                            |
                            <a href="{{ route('loans.edit', $loan->id) }}">
                                Edit
                            </a>
                            |

                            <form class="inline"
                                  action="{{ route('loans.destroy', $loan->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'user' ? 7 : 8 }}">
                        Belum ada data peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links() }}
@endsection