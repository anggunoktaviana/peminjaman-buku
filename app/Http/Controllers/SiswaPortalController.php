<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class SiswaPortalController extends Controller
{
    public function index()
    {
        $books = Book::where('status', 'tersedia')->latest()->take(8)->get();
        
        $peminjamanSaya = Peminjaman::with('book')
            ->whereHas('siswa', function($q) {
                $q->where('nis', Auth::user()->nis);
            })
            ->latest()
            ->get();

        return view('siswa-portal.index', compact('books', 'peminjamanSaya'));
    }

    // Halaman daftar buku untuk siswa
    public function books()
    {
        $books = Book::latest()->paginate(12);
        return view('siswa-portal.books', compact('books'));
    }

    public function riwayat()
{
    $peminjaman = Peminjaman::with('book')
        ->whereHas('siswa', function($q) {
            $q->where('nis', Auth::user()->nis);
        })
        ->latest()
        ->get();

    return view('siswa-portal.riwayat', compact('peminjaman'));
}
}