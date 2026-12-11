<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamen = Peminjaman::with(['book', 'siswa'])->latest()->get();
        return view('peminjamen.index', compact('peminjamen'));
    }

    public function create()
    {
        $books = Book::where('status', 'tersedia')->get();
        return view('peminjamen.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'nama_peminjam' => 'required|string|max:255',
            'email_peminjam' => 'required|email',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam'
        ]);

        $book = Book::findOrFail($request->book_id);
        
        if (!$book->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia');
        }

        $peminjaman = Peminjaman::create($request->only([
            'book_id',
            'nama_peminjam',
            'email_peminjam',
            'tanggal_pinjam',
            'tanggal_kembali',
            'status',
        ]));
        $book->decrementStok();

        return redirect()->route('peminjamen.index')->with('success', 'Peminjaman berhasil');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $books = Book::all();
        return view('peminjamen.edit', compact('peminjaman', 'books'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'nama_peminjam' => 'required|string|max:255',
            'email_peminjam' => 'required|email',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan'
        ]);

        $oldStatus = $peminjaman->status;
        if ($peminjaman->approval_status !== 'approved' && $request->status !== $oldStatus) {
            return back()->with('error', 'Status permintaan hanya dapat diubah setelah disetujui.');
        }

        $peminjaman->update($request->only([
            'book_id',
            'nama_peminjam',
            'email_peminjam',
            'tanggal_pinjam',
            'tanggal_kembali',
            'status',
        ]));

        // Update stok jika status berubah
        if ($oldStatus !== 'dikembalikan' && $request->status === 'dikembalikan') {
            $peminjaman->markReturned();
            $book = Book::find($request->book_id);
            $book->incrementStok();
        } elseif ($oldStatus === 'dikembalikan' && $request->status === 'dipinjam') {
            $peminjaman->forceFill([
                'tanggal_dikembalikan' => null,
                'denda' => 0,
                'denda_dibayar_at' => null,
            ])->save();
        }

        return redirect()->route('peminjamen.index')->with('success', 'Peminjaman berhasil diupdate');
    }

    public function markFinePaid(Peminjaman $peminjaman)
    {
        if ($peminjaman->approval_status !== 'approved' || $peminjaman->status !== 'dikembalikan' || $peminjaman->denda <= 0) {
            return back()->with('error', 'Tidak ada denda yang dapat dibayar pada peminjaman ini.');
        }

        if ($peminjaman->denda_dibayar_at) {
            return back()->with('error', 'Denda peminjaman ini sudah ditandai lunas.');
        }

        $peminjaman->forceFill(['denda_dibayar_at' => now()])->save();

        return back()->with('success', 'Pembayaran denda berhasil dicatat.');
    }

    public function approve(Peminjaman $peminjaman)
    {
        return DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->approval_status !== 'pending') {
                return back()->with('error', 'Permintaan ini sudah diproses.');
            }

            $book = Book::whereKey($peminjaman->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok <= 0) {
                return back()->with('error', 'Stok buku sudah habis. Permintaan belum dapat disetujui.');
            }

            $tanggalPinjam = today();
            $peminjaman->forceFill([
                'approval_status' => 'approved',
                'status' => 'dipinjam',
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalPinjam->copy()->addDays(7),
            ])->save();

            $book->decrementStok();

            return redirect()->route('peminjamen.index')
                ->with('success', "Permintaan peminjaman buku {$book->judul} disetujui.");
        });
    }

    public function reject(Peminjaman $peminjaman)
    {
        return DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->approval_status !== 'pending') {
                return back()->with('error', 'Permintaan ini sudah diproses.');
            }

            $peminjaman->update(['approval_status' => 'rejected']);

            return redirect()->route('peminjamen.index')
                ->with('success', 'Permintaan peminjaman berhasil ditolak.');
        });
    }

    public function markReturned(Peminjaman $peminjaman)
    {
        if ($peminjaman->approval_status !== 'approved' || $peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Buku ini belum disetujui atau sudah dikembalikan.');
        }

        $peminjaman->markReturned();
        $peminjaman->book->incrementStok();

        $message = 'Pengembalian buku berhasil dicatat.';
        if ($peminjaman->denda > 0) {
        $message .= ' Denda keterlambatan: Rp' . number_format($peminjaman->denda, 0, ',', '.') . '.';
        }

        return back()->with('success', $message);
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Kembalikan stok jika masih dipinjam
        if ($peminjaman->approval_status === 'approved' && $peminjaman->status === 'dipinjam') {
            $book = $peminjaman->book;
            $book->incrementStok();
        }

        $peminjaman->delete();
        return redirect()->route('peminjamen.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}