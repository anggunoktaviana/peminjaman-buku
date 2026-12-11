<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanFineTest extends TestCase
{
    use RefreshDatabase;

    public function test_fine_is_two_thousand_for_each_day_late(): void
    {
        $peminjaman = new Peminjaman([
            'tanggal_kembali' => '2026-11-01',
        ]);

        $this->assertSame(0, $peminjaman->calculateFineAmount(Carbon::parse('2026-11-01')));
        $this->assertSame(2000, $peminjaman->calculateFineAmount(Carbon::parse('2026-11-02')));
        $this->assertSame(14000, $peminjaman->calculateFineAmount(Carbon::parse('2026-11-08')));
    }

    public function test_due_date_is_not_overdue_until_the_following_day(): void
    {
        $peminjaman = new Peminjaman([
            'tanggal_kembali' => '2026-11-25',
            'status' => 'dipinjam',
            'approval_status' => 'approved',
        ]);

        $this->travelTo(Carbon::parse('2026-11-25 15:00:00'));
        $this->assertFalse($peminjaman->isOverdue());

        $this->travelTo(Carbon::parse('2026-11-26 00:01:00'));
        $this->assertTrue($peminjaman->isOverdue());
    }

    public function test_student_sees_the_current_fine_on_an_overdue_loan(): void
    {
        $this->travelTo(Carbon::parse('2026-11-25'));
        [$user, $siswa, $book] = $this->createStudentAndBook();
        Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => '2026-11-11',
            'tanggal_kembali' => '2026-11-18',
            'status' => 'dipinjam',
        ]);

        $this->actingAs($user)
            ->get(route('siswa.peminjaman'))
            ->assertOk()
            ->assertSee('Denda keterlambatan:')
            ->assertSee('Rp14.000')
            ->assertSee('Rp2.000 per hari keterlambatan');
    }

    public function test_admin_can_record_book_return_and_increases_book_stock(): void
    {
        $this->travelTo(Carbon::parse('2026-11-22'));
        [, $siswa, $book] = $this->createStudentAndBook();
        $admin = User::factory()->create(['role' => 'admin']);
        $peminjaman = Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => '2026-10-25',
            'tanggal_kembali' => '2026-11-08',
            'status' => 'dipinjam',
        ]);

        $this->actingAs($admin)
            ->get(route('peminjamen.index'))
            ->assertOk()
            ->assertSee('Tandai Dikembalikan');

        $this->actingAs($admin)
            ->from(route('peminjamen.index'))
            ->patch(route('peminjamen.return', $peminjaman))
            ->assertRedirect()
            ->assertSessionHas('success', 'Pengembalian buku berhasil dicatat. Denda keterlambatan: Rp28.000.');

        $this->assertDatabaseHas('peminjamen', [
            'id' => $peminjaman->id,
            'status' => 'dikembalikan',
            'denda' => 28000,
            'denda_dibayar_at' => null,
        ]);
        $this->assertSame('2026-11-22', $peminjaman->fresh()->tanggal_dikembalikan->toDateString());
        $this->assertSame(1, $book->fresh()->stok);
    }

    public function test_student_cannot_use_admin_return_action(): void
    {
        [$user, $siswa, $book] = $this->createStudentAndBook();
        $peminjaman = Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => today(),
            'tanggal_kembali' => today()->addDays(7),
            'status' => 'dipinjam',
        ]);

        $this->actingAs($user)
            ->get(route('siswa.peminjaman'))
            ->assertOk()
            ->assertDontSee('Kembalikan Buku')
            ->assertSee('Pengembalian hanya dapat diproses oleh admin');

        $this->actingAs($user)
            ->patch(route('peminjamen.return', $peminjaman))
            ->assertForbidden();

        $this->actingAs($user)
            ->post('/portal/kembalikan/' . $peminjaman->id)
            ->assertNotFound();

        $this->assertSame('dipinjam', $peminjaman->fresh()->status);
        $this->assertSame(0, $book->fresh()->stok);
    }

    public function test_admin_can_record_fine_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, $siswa, $book] = $this->createStudentAndBook();
        $peminjaman = Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => '2026-10-25',
            'tanggal_kembali' => '2026-11-08',
            'status' => 'dikembalikan',
        ]);
        $peminjaman->forceFill([
            'tanggal_dikembalikan' => '2026-11-22',
            'denda' => 28000,
        ])->save();

        $this->actingAs($admin)
            ->patch(route('peminjamen.pay-fine', $peminjaman))
            ->assertRedirect()
            ->assertSessionHas('success', 'Pembayaran denda berhasil dicatat.');

        $this->assertNotNull($peminjaman->fresh()->denda_dibayar_at);
    }

    private function createStudentAndBook(): array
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
        $book = Book::create([
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis',
            'isbn' => '9780000000001',
            'stok' => 0,
            'status' => 'dipinjam',
        ]);

        return [$user, $siswa, $book];
    }
}
