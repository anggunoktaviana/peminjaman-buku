<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class UpdateBookImagesSeeder extends Seeder
{
    public function run()
    {
        // Mapping judul buku dengan URL gambar novel
        $images = [
            'Laskar Pelangi' => 'https://upload.wikimedia.org/wikipedia/id/8/8e/Laskar_pelangi_sampul.jpg',
            
            'Sapiens: A Brief History of Humankind' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1420585954i/23692271.jpg',
            
            'Atomic Habits' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1655988385i/40121378.jpg',
            
            'Bumi Manusia' => 'https://upload.wikimedia.org/wikipedia/id/5/5f/Bumi_Manusia.jpg',
            
            'The Power of Habit' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1545854312i/12609433.jpg',
            
            'Perahu Kertas' => 'https://upload.wikimedia.org/wikipedia/id/3/36/Perahu_Kertas.jpg',
            
            'The Psychology of Money' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1581527774i/41881472.jpg',
            
            'Harry Potter and the Philosopher\'s Stone' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1598823299i/42844155.jpg',
            
            'The Hobbit' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1546071216i/5907.jpg',
            
            'To Kill a Mockingbird' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1553383690i/2657.jpg',
            
            '1984' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1657781256i/61439040.jpg',
            
            'The Great Gatsby' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1490528560i/4671.jpg',
            
            'Think and Grow Rich' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1463241782i/30186948.jpg',
            
            'The Little Prince' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1367545443i/157993.jpg',
            
            'A Brief History of Time' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1333578746i/3869.jpg',
        ];

        $updated = 0;
        foreach ($images as $judul => $fotoUrl) {
            $result = Book::where('judul', $judul)->update(['foto' => $fotoUrl]);
            if ($result) {
                $updated++;
                $this->command->info("✅ Updated: {$judul}");
            } else {
                $this->command->warn("⚠️  Not found: {$judul}");
            }
        }

        $this->command->info("🎉 Total {$updated} buku berhasil diupdate gambarnya!");
    }
}