<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'isbn' => '9789793062795',
                'stok' => 10,
                'foto' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'Sapiens: A Brief History of Humankind',
                'penulis' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'stok' => 8,
                'foto' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'isbn' => '9780735211292',
                'stok' => 7,
                'foto' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'isbn' => '9789792225794',
                'stok' => 5,
                'foto' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'Harry Potter and the Philosopher\'s Stone',
                'penulis' => 'J.K. Rowling',
                'isbn' => '9780439708180',
                'stok' => 12,
                'foto' => 'https://images.unsplash.com/photo-1523800503107-5bc3ba2a6f81?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'The Hobbit',
                'penulis' => 'J.R.R. Tolkien',
                'isbn' => '9780547928227',
                'stok' => 6,
                'foto' => 'https://images.unsplash.com/photo-1621351183012-e2f9972dd9bf?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => '1984',
                'penulis' => 'George Orwell',
                'isbn' => '9780451524935',
                'stok' => 7,
                'foto' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'The Great Gatsby',
                'penulis' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'stok' => 4,
                'foto' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'Perahu Kertas',
                'penulis' => 'Dee Lestari',
                'isbn' => '9789791227784',
                'stok' => 4,
                'foto' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'The Power of Habit',
                'penulis' => 'Charles Duhigg',
                'isbn' => '9780812981605',
                'stok' => 6,
                'foto' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'The Psychology of Money',
                'penulis' => 'Morgan Housel',
                'isbn' => '9781789616482',
                'stok' => 9,
                'foto' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'To Kill a Mockingbird',
                'penulis' => 'Harper Lee',
                'isbn' => '9780061120084',
                'stok' => 5,
                'foto' => 'https://images.unsplash.com/photo-1523800503107-5bc3ba2a6f81?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'Think and Grow Rich',
                'penulis' => 'Napoleon Hill',
                'isbn' => '9781937879556',
                'stok' => 3,
                'foto' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'The Little Prince',
                'penulis' => 'Antoine de Saint-Exupéry',
                'isbn' => '9780156012195',
                'stok' => 8,
                'foto' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ],
            [
                'judul' => 'A Brief History of Time',
                'penulis' => 'Stephen Hawking',
                'isbn' => '9780553380163',
                'stok' => 5,
                'foto' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&h=600&fit=crop',
                'status' => 'tersedia'
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        $this->command->info('15 buku dengan foto berhasil ditambahkan!');
    }
}