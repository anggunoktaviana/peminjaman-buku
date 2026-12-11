<?php

namespace Database\Seeders;

use App\Models\Rating;
use App\Models\Siswa;
use App\Models\Book;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua ID siswa & buku yang ada
        $siswaIds = Siswa::pluck('id')->toArray();
        $bookIds = Book::pluck('id')->toArray();

        // Kalau tidak ada siswa/buku, skip
        if (empty($siswaIds) || empty($bookIds)) {
            $this->command->warn('Tidak ada siswa atau buku. Skip RatingSeeder.');
            return;
        }

        // Buat 100 rating random untuk simulasi data asli
        for ($i = 0; $i < 100; $i++) {
            Rating::create([
                'siswa_id' => $siswaIds[array_rand($siswaIds)],
                'book_id'  => $bookIds[array_rand($bookIds)],
                'rating'   => rand(3, 5), // 3-5 bintang (biar rata-rata tinggi)
                'ulasan'   => null,
            ]);
        }

        $this->command->info('100 rating berhasil dibuat.');
    }
}