<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class NovelBooksSeeder extends Seeder
{
    public function run()
    {
        $novels = [
            'Laskar Pelangi' => ['Andrea Hirata', '9789793062795', 5],
            'Bumi Manusia' => ['Pramoedya Ananta Toer', '9789792225794', 3],
            'Perahu Kertas' => ['Dee Lestari', '9789791227784', 4],
            'Ronggeng Dukuh Paruk' => ['Ahmad Tohari', '9789792226053', 2],
            'Negeri 5 Menara' => ['Ahmad Fuadi', '9789792248625', 6],
            'Cantik Itu Luka' => ['Eka Kurniawan', '9789799102391', 3],
            'Hujan' => ['Tere Liye', '9786020331650', 5],
            'Pulang' => ['Tere Liye', '9786020333166', 4],
            'Percy Jackson: The Lightning Thief' => ['Rick Riordan', '9780786838653', 7],
            'The Hunger Games' => ['Suzanne Collins', '9780439023481', 5],
            'Animal Farm' => ['George Orwell', '9780451526342', 4],
            'Dune' => ['Frank Herbert', '9780441172719', 3],
            'The Old Man and the Sea' => ['Ernest Hemingway', '9780684801223', 2],
            'Matilda' => ['Roald Dahl', '9780142410370', 4],
        ];

        // ====== ISI URL GAMBAR ANDA DI SINI ======
        $customImages = [
            'Laskar Pelangi' => 'https://URL-LASKAR-PELANGI.jpg',
            'Bumi Manusia' => 'https://URL-BUMI-MANUSIA.jpg',
            'Perahu Kertas' => 'https://URL-PERAHU-KERTAS.jpg',
            'Ronggeng Dukuh Paruk' => 'https://URL-RONGGENG.jpg',
            'Negeri 5 Menara' => 'https://URL-NEGERI-5-MENARA.jpg',
            'Cantik Itu Luka' => 'https://URL-CANTIK-ITU-LUKA.jpg',
            'Hujan' => 'https://URL-HUJAN.jpg',
            'Pulang' => 'https://URL-PULANG.jpg',
            'Percy Jackson: The Lightning Thief' => 'https://URL-PERCY-JACKSON.jpg',
            'The Hunger Games' => 'https://URL-HUNGER-GAMES.jpg',
            'Animal Farm' => 'https://URL-ANIMAL-FARM.jpg',
            'Dune' => 'https://URL-DUNE.jpg',
            'The Old Man and the Sea' => 'https://URL-OLD-MAN-SEA.jpg',
            'Matilda' => 'https://URL-MATILDA.jpg',
        ];
        // ==========================================

        foreach ($novels as $judul => $data) {
            [$penulis, $isbn, $stok] = $data;
            $fotoUrl = $customImages[$judul] ?? $this->fetchCover($judul, $penulis, $isbn);

            Book::updateOrCreate(
                ['judul' => $judul],
                [
                    'penulis' => $penulis,
                    'isbn' => $isbn,
                    'stok' => $stok,
                    'status' => 'tersedia',
                    'foto' => $fotoUrl,
                ]
            );

            $this->command->info("✅ {$judul}");
        }
    }

    private function fetchCover($judul, $penulis, $isbn)
    {
        try {
            $url = "https://covers.openlibrary.org/b/isbn/{$isbn}-L.jpg";
            $headers = @get_headers($url);
            if ($headers && strpos($headers[0], '200') !== false) {
                $imgSize = @getimagesize($url);
                if ($imgSize && $imgSize[0] > 10) {
                    return $url;
                }
            }
        } catch (\Exception $e) {}

        $initial = urlencode(substr($judul, 0, 2));
        return "https://ui-avatars.com/api/?name={$initial}&size=400&background=667eea&color=fff&bold=true";
    }
}