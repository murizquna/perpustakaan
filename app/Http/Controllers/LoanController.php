<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
         $query = Loan::with([
        'member',
        'user',
        'loanItems.book'
    ]);

    // User hanya melihat peminjamannya sendiri
    if (auth()->user()->role === 'user') {
        $query->where('user_id', auth()->id());
    }

    $loans = $query->paginate(10);

    return view('loans.index', compact('loans'));
    }

    // Menampilkan form peminjaman
   public function create()
{
    $books = Book::where('stok', '>', 0)->get();

    $selectedBookId = request('book_id');
    $selectedBook = Book::find($selectedBookId);

    $member = null;

    if (auth()->user()->role == 'user') {
        $member = Member::where('email', auth()->user()->email)
            ->where('status', 'aktif')
            ->first();
    }

    $members = Member::where('status', 'aktif')->get();

    return view('loans.create', compact(
        'books',
        'selectedBook',
        'members',
        'member'
    ));
}

    // Menyimpan transaksi peminjaman
    public function store(Request $request)
{
    $isUser = auth()->user()->role == 'user';

    $rules = [
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        'book_ids' => 'required|array|min:1',
        'book_ids.*' => 'integer|exists:books,id',
    ];

    if (!$isUser) {
        $rules['member_id'] = 'required|integer|exists:members,id';
    }

    $validated = $request->validate($rules);

    // Mengambil data anggota berdasarkan email akun login
    if ($isUser) {
        $member = Member::where('email', auth()->user()->email)
            ->where('status', 'aktif')
            ->first();

        if (!$member) {
            return back()
                ->withInput()
                ->with('error', 'Data anggota tidak ditemukan atau tidak aktif.');
        }

        $memberId = $member->id;
    } else {
        $memberId = $validated['member_id'];
    }

    // Memastikan buku masih tersedia
    foreach ($validated['book_ids'] as $bookId) {
        $book = Book::findOrFail($bookId);

        if ($book->stok <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Buku ' . $book->judul . ' sudah tidak tersedia.');
        }
    }

    DB::transaction(function () use ($validated, $memberId) {
        $loan = Loan::create([
            'member_id' => $memberId,
            'user_id' => auth()->id(),
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
        ]);

        foreach ($validated['book_ids'] as $bookId) {
            $loan->loanItems()->create([
                'book_id' => $bookId
            ]);
        }
    });

    return redirect()->route('dashboard')
        ->with('success', 'Peminjaman berhasil dibuat.');
}

    // Detail peminjaman
    public function show(string $id)
    {
        $loan = Loan::with([
            'member',
            'user',
            'loanItems.book'
        ])->findOrFail($id);

        return view('loans.show', compact('loan'));
    }

    // Form edit peminjaman
    public function edit(string $id)
    {
        $loan = Loan::with([
            'member',
            'user',
            'loanItems.book'
        ])->findOrFail($id);

        return view('loans.edit', compact('loan'));
    }

    // Update peminjaman
    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        $loan->update($validated);

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil diperbarui.');
    }

    // Hapus peminjaman
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);

        $loan->loanItems()->delete();
        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil dihapus.');
    }

    // Pengembalian buku
    public function kembalikan(string $id)
    {
        $loan = Loan::findOrFail($id);

        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now()->toDateString(),
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }

    // Laporan peminjaman
    public function report(Request $request)
    {
        $body = [
            'data' => [],
            'meta' => null
        ];

        try {
            $response = Http::get(
                config('services.internal_api.base_url') . '/api/loans',
                [
                    'page' => $request->query('page', 1),
                ]
            );

            if ($response->successful()) {
                $body = $response->json();
            }

        } catch (ConnectionException $e) {
            // API tidak dapat dihubungi
        }

        return view('loans.report', [
            'loans' => $body['data'] ?? [],
            'meta' => $body['meta'] ?? null,
        ]);
    }
}
