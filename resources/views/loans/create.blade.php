@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('style')
    <style>
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 6px;
            margin-top: 4px;
            box-sizing: border-box;
        }

        .checkbox-list {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 10px;
            margin-top: 4px;
            max-height: 200px;
            overflow-y: auto;
        }

        .error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 4px;
        }

        .btn {
            margin-top: 20px;
            padding: 8px 16px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .readonly {
            background: #f3f4f6;
        }
    </style>
@endsection

@section('content')

    <h1>Tambah Peminjaman</h1>

    <p>
        <a href="{{ route('dashboard') }}">
            &larr; Kembali ke Dashboard
        </a>
    </p>

    @if (session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        {{-- DATA ANGGOTA --}}
        @if (auth()->user()->role == 'user')

            <label>Nama Anggota</label>

            @if ($member)
                <input type="text" value="{{ $member->nama }}" class="readonly" readonly>
            @else
                <div class="error">
                    Data anggota belum ditemukan. Pastikan email akun
                    login sama dengan email yang terdaftar di data anggota.
                </div>
            @endif
        @else
            <label for="member_id">Anggota</label>

            <select name="member_id" id="member_id" required>
                <option value="">Pilih Anggota</option>

                @foreach ($members as $m)
                    <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                        {{ $m->nama }}
                    </option>
                @endforeach
            </select>

            @error('member_id')
                <div class="error">{{ $message }}</div>
            @enderror

        @endif

        {{-- BUKU YANG DIPINJAM --}}
        <label>Buku yang Dipinjam</label>

        <div class="checkbox-list">

            @if ($selectedBook)

                <input type="hidden" name="book_ids[]" value="{{ $selectedBook->id }}">

                <label>
                    {{ $selectedBook->judul }}
                </label>
            @else
                @foreach ($books as $book)
                    <label>
                        <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" style="width: auto;"
                            {{ in_array($book->id, old('book_ids', [])) ? 'checked' : '' }}>

                        {{ $book->judul }}
                    </label>
                @endforeach

            @endif

        </div>

        @error('book_ids')
            <div class="error">{{ $message }}</div>
        @enderror

        {{-- TANGGAL PINJAM --}}
        <label for="tanggal_pinjam">Tanggal Pinjam</label>

        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" required>

        @error('tanggal_pinjam')
            <div class="error">{{ $message }}</div>
        @enderror

        {{-- TANGGAL KEMBALI --}}
        <label for="tanggal_kembali">Tanggal Kembali</label>

        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required>

        @error('tanggal_kembali')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">
            Simpan Peminjaman
        </button>

    </form>

@endsection
