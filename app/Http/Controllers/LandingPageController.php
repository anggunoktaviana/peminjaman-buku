<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Rating;   // ← TAMBAH INI
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Data untuk landing page
        $totalBooks = Book::count();
        $totalPeminjaman = Peminjaman::count();
        $books = Book::inRandomOrder()->take(6)->get();
        
        // ✅ Ambil dari database
        $avgRating = Rating::rataRata();
        
        // Kalau tidak ada rating di DB, tampil 0
        $avgRating = $avgRating > 0 ? round($avgRating, 1) : 0;
        
        return view('landing', compact('totalBooks', 'totalPeminjaman', 'books', 'avgRating'));
    }
}