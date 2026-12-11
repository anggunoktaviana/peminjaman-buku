<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentBorrowingLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_borrow_a_third_book_before_returning_one(): void
    {
        [$user, $siswa] = $this->createStudent();
        $this->createActiveLoan($siswa, $this->createBook('Buku Satu'));
        $this->createActiveLoan($siswa, $this->createBook('Buku Dua'));
        $thirdBook = $this->createBook('Buku Tiga', 1);

        $this->actingAs($user)
            ->from(route('siswa.books'))
            ->post(route('siswa.pinjam', $thirdBook))
            ->assertRedirect(route('siswa.books'))
            ->assertSessionHas('error', 'Batas maksimal 2 permintaan atau pinjaman sekaligus sudah tercapai. Kembalikan buku atau tunggu keputusan admin atas permintaan yang masih diproses.');

        $this->assertSame(2, Peminjaman::where('siswa_id', $siswa->id)->where('status', 'dipinjam')->count());
        $this->assertDatabaseMissing('peminjamen', [
            'siswa_id' => $siswa->id,
            'book_id' => $thirdBook->id,
        ]);
        $this->assertSame(1, $thirdBook->fresh()->stok);
    }

    public function test_returned_books_do_not_count_towards_the_active_loan_limit(): void
    {
        [$user, $siswa] = $this->createStudent();
        $this->createActiveLoan($siswa, $this->createBook('Buku Aktif'));

        for ($number = 1; $number <= 2; $number++) {
            $returnedLoan = $this->createActiveLoan($siswa, $this->createBook("Buku Lama {$number}"));
            $returnedLoan->update(['status' => 'dikembalikan']);
        }

        $newBook = $this->createBook('Buku Baru', 1);

        $this->actingAs($user)
            ->post(route('siswa.pinjam', $newBook))
            ->assertRedirect(route('siswa.peminjaman'))
            ->assertSessionHas('success');

        $this->assertSame(2, Peminjaman::where('siswa_id', $siswa->id)->where('status', 'dipinjam')->count());
        $this->assertDatabaseHas('peminjamen', [
            'siswa_id' => $siswa->id,
            'book_id' => $newBook->id,
            'approval_status' => 'pending',
        ]);
        $this->assertSame(1, $newBook->fresh()->stok);
    }

    public function test_book_detail_warns_when_student_has_reached_the_loan_limit(): void
    {
        [$user, $siswa] = $this->createStudent();
        $this->createActiveLoan($siswa, $this->createBook('Buku Satu'));
        $this->createActiveLoan($siswa, $this->createBook('Buku Dua'));
        $thirdBook = $this->createBook('Buku Tiga', 1);

        $this->actingAs($user)
            ->get(route('katalog.show', $thirdBook))
            ->assertOk()
            ->assertSee('Batas maksimal 2 permintaan')
            ->assertSee('Selesaikan pinjaman')
            ->assertDontSee('Pinjam Buku');
    }

    private function createStudent(): array
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'nis' => '2026123',
            'kelas' => 'XII IPA 1',
            'is_approved' => true,
        ]);

        $siswa = Siswa::create([
            'nis' => $user->nis,
            'nama' => $user->name,
            'kelas' => $user->kelas,
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);

        return [$user, $siswa];
    }

    private function createActiveLoan(Siswa $siswa, Book $book): Peminjaman
    {
        return Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => today(),
            'tanggal_kembali' => today()->addDays(7),
            'status' => 'dipinjam',
        ]);
    }

    private function createBook(string $title, int $stock = 0): Book
    {
        return Book::create([
            'judul' => $title,
            'penulis' => 'Penulis',
            'isbn' => '978' . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT),
            'stok' => $stock,
            'status' => $stock > 0 ? 'tersedia' : 'dipinjam',
        ]);
    }
}
