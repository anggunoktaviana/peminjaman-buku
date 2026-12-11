<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanSiswaController extends Controller
{
    private const MAX_ACTIVE_LOANS = 2;

    public function index()
    {
        $siswa = Siswa::where('nis', Auth::user()->nis)->first();
        
        $peminjaman = $siswa 
            ? Peminjaman::with('book')
                ->where('siswa_id', $siswa->id)
                ->latest()
                ->get()
            : collect();

        return view('siswa-portal.peminjaman-saya', compact('peminjaman'));
    }

    public function store(Request $request, Book $book)
    {
        // Cek apakah siswa aktif
        $siswa = Siswa::where('nis', Auth::user()->nis)->first();

        // Kalau belum terdaftar sebagai siswa, buat otomatis
        if (!$siswa) {
            $siswa = Siswa::create([
                'nis' => Auth::user()->nis,
                'nama' => Auth::user()->name,
                'kelas' => Auth::user()->kelas ?? '-',
                'jenis_kelamin' => 'L',
                'status' => 'aktif',
            ]);
        }

        // Cek stok buku
        if ($book->stok <= 0) {
            return back()->with('error', 'Maaf, stok buku habis!');
        }

        // Cek apakah siswa sedang pinjam buku ini (belum dikembalikan)
        $sudahPinjam = Peminjaman::where('siswa_id', $siswa->id)
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->whereIn('approval_status', ['pending', 'approved'])
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Anda sudah memiliki permintaan atau pinjaman aktif untuk buku ini.');
        }

        $jumlahDipinjam = Peminjaman::where('siswa_id', $siswa->id)
            ->where('status', 'dipinjam')
            ->whereIn('approval_status', ['pending', 'approved'])
            ->count();

        if ($jumlahDipinjam >= self::MAX_ACTIVE_LOANS) {
            return back()->with('error', 'Batas maksimal 2 permintaan atau pinjaman sekaligus sudah tercapai. Kembalikan buku atau tunggu keputusan admin atas permintaan yang masih diproses.');
        }

        // Buat peminjaman
        Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => Carbon::now(),
            'tanggal_kembali' => Carbon::now()->addDays(7),
            'status' => 'dipinjam',
            'approval_status' => 'pending',
        ]);

        return redirect()->route('siswa.peminjaman')
            ->with('success', 'Permintaan peminjaman buku "' . $book->judul . '" berhasil dikirim dan sedang menunggu persetujuan admin.');
    }

}