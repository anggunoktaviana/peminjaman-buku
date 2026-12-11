<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{


    public function index()
    {
        // =========================
        // STATS UTAMA
        // =========================
        $totalBooks = Book::count();

        $totalSiswa = Siswa::count();

        $totalPeminjaman = Peminjaman::count();

        $activePeminjaman = Peminjaman::where('approval_status', 'approved')
            ->where('status', 'dipinjam')
            ->count();

        $overduePeminjaman = Peminjaman::where('approval_status', 'approved')
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', Carbon::now())
            ->count();


        // =========================
        // BUKU TERSEDIA
        // =========================
        $bukuDipinjam = Peminjaman::where('approval_status', 'approved')
    ->where('status', 'dipinjam')
    ->distinct()
    ->pluck('book_id')
    ->count();

$bukuTersedia = max(0, $totalBooks - $bukuDipinjam);

$persenTersedia = $totalBooks > 0
    ? round(($bukuTersedia / $totalBooks) * 100)
    : 0;

$persenDipinjam = $totalBooks > 0
    ? round(($bukuDipinjam / $totalBooks) * 100)
    : 0;


        // =========================
        // BUKU TERPOPULER
        // =========================
        $topBooks = Peminjaman::select(
                'book_id',
                DB::raw('COUNT(*) as total')
            )
            ->with('book')
            ->where('approval_status', 'approved')
            ->groupBy('book_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();


        // =========================
        // PEMINJAMAN TERBARU
        // =========================
        $recentPeminjaman = Peminjaman::with([
                'book',
                'siswa'
            ])
            ->latest()
            ->limit(5)
            ->get();


        // =========================
        // SISWA PALING AKTIF
        // =========================
        $topSiswa = Peminjaman::select(
                'siswa_id',
                DB::raw('COUNT(*) as total')
            )
            ->with('siswa')
            ->where('approval_status', 'approved')
            ->groupBy('siswa_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();


        // =========================
        // DATA PEMINJAMAN PER BULAN
        // =========================
        $monthlyData = Peminjaman::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->where('approval_status', 'approved')
            ->groupBy('month')
            ->orderBy('month')
            ->get();


        // =========================
        // DATA CHART 12 BULAN
        // =========================
        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {

            $found = $monthlyData->firstWhere('month', $i);

            $chartData[] = $found
                ? $found->total
                : 0;
        }


        // =========================
        // KIRIM DATA KE DASHBOARD
        // =========================
        return view('dashboard', compact(
    'totalBooks',
    'totalSiswa',
    'totalPeminjaman',
    'activePeminjaman',
    'overduePeminjaman',
    'bukuTersedia',
    'bukuDipinjam',
    'persenTersedia',
    'persenDipinjam',
    'topBooks',
    'recentPeminjaman',
    'topSiswa',
    'chartData'
));
    }
}