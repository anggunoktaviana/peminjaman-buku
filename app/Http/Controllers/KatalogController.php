<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter by status
if ($request->has('status') && $request->status != '') {
    if ($request->status == 'dipinjam') {
        // Buku yang sedang dipinjam = ada di tabel peminjamen dengan status 'dipinjam'
        $query->whereHas('peminjamen', function($q) {
    $q->where('approval_status', 'approved')
        ->where('status', 'dipinjam');
        });
    } else {
        $query->where('status', $request->status);
    }
}

        // Sort
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'judul_asc':
                $query->orderBy('judul', 'asc');
                break;
            case 'judul_desc':
                $query->orderBy('judul', 'desc');
                break;
            case 'stok':
                $query->orderBy('stok', 'desc');
                break;
            default:
                $query->latest();
        }

        $books = $query->paginate(12)->withQueryString();
        
        $totalBooks = Book::count();
        $totalTersedia = Book::where('status', 'tersedia')->count();
        $totalDipinjam = \App\Models\Peminjaman::where('approval_status', 'approved')
    ->where('status', 'dipinjam')
    ->distinct('book_id')
    ->count('book_id');

        return view('katalog.index', compact(
            'books', 
            'totalBooks', 
            'totalTersedia', 
            'totalDipinjam'
        ));
    }

    public function show(Book $book)
    {
        $relatedBooks = Book::where('id', '!=', $book->id)
            ->where('status', 'tersedia')
            ->inRandomOrder()
            ->take(4)
            ->get();

        $activeLoanCount = Auth::check() && Auth::user()->isSiswa()
            ? Peminjaman::whereHas('siswa', function ($query) {
                $query->where('nis', Auth::user()->nis);
            })->where('status', 'dipinjam')
                ->whereIn('approval_status', ['pending', 'approved'])
                ->count()
            : 0;

        return view('katalog.show', compact('book', 'relatedBooks', 'activeLoanCount'));
    }
}