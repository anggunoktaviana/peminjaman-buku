<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run()
    {
        // Cari buku yang tersedia
        $book = Book::where('judul', 'Laskar Pelangi')->first();
        
        if ($book) {
            Peminjaman::create([
                'book_id' => $book->id,
                'nama_peminjam' => 'Budi Santoso',
                'email_peminjam' => 'budi@email.com',
                'tanggal_pinjam' => Carbon::now()->subDays(5),
                'tanggal_kembali' => Carbon::now()->addDays(2),
                'status' => 'dipinjam'
            ]);
            
            // Kurangi stok
            $book->decrementStok();
        }
    }
}