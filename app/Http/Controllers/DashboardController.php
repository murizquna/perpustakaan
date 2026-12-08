<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_buku' => Book::count(),
            'total_anggota' => DB::table('users')
                ->where('role', 'user')
                ->count(),
            'peminjaman_aktif' => DB::table('loans')
                ->whereNull('tanggal_kembali')
                ->count(),
        ];

        $books = Book::latest()->paginate(4);

        return view('dashboard', compact('stats', 'books'));
    }
}
