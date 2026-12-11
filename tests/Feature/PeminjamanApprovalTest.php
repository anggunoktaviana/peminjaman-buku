<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_request_waits_for_admin_without_reducing_stock(): void
    {
        [$student, , $book] = $this->createStudentAndBook();

        $this->actingAs($student)
            ->post(route('siswa.pinjam', $book))
            ->assertRedirect(route('siswa.peminjaman'))
            ->assertSessionHas('success', "Permintaan peminjaman buku \"{$book->judul}\" berhasil dikirim dan sedang menunggu persetujuan admin.");

        $this->assertDatabaseHas('peminjamen', [
            'book_id' => $book->id,
            'approval_status' => 'pending',
            'status' => 'dipinjam',
        ]);
        $this->assertSame(1, $book->fresh()->stok);

        $this->actingAs($student)
            ->get(route('siswa.peminjaman'))
            ->assertOk()
            ->assertSee('Menunggu persetujuan admin')
            ->assertDontSee('Pengembalian hanya dapat diproses oleh admin');
    }

    public function test_admin_approval_starts_loan_period_and_reduces_stock(): void
    {
        $this->travelTo(Carbon::parse('2026-11-25'));
        [, $siswa, $book] = $this->createStudentAndBook();
        $admin = User::factory()->create(['role' => 'admin']);
        $request = $this->createPendingRequest($siswa, $book);

        $this->actingAs($admin)
            ->get(route('peminjamen.index'))
            ->assertOk()
            ->assertSee('Menunggu Persetujuan')
            ->assertSee('Setujui')
            ->assertSee('Tolak');

        $this->actingAs($admin)
            ->patch(route('peminjamen.approve', $request))
            ->assertRedirect(route('peminjamen.index'))
            ->assertSessionHas('success', "Permintaan peminjaman buku {$book->judul} disetujui.");

        $this->assertDatabaseHas('peminjamen', [
            'id' => $request->id,
            'approval_status' => 'approved',
            'status' => 'dipinjam',
        ]);
        $this->assertSame('2026-11-25', $request->fresh()->tanggal_pinjam->toDateString());
        $this->assertSame('2026-12-02', $request->fresh()->tanggal_kembali->toDateString());
        $this->assertSame(0, $book->fresh()->stok);
    }

    public function test_rejected_request_does_not_consume_stock_and_student_can_request_again(): void
    {
        [$student, $siswa, $book] = $this->createStudentAndBook();
        $admin = User::factory()->create(['role' => 'admin']);
        $request = $this->createPendingRequest($siswa, $book);

        $this->actingAs($admin)
            ->patch(route('peminjamen.reject', $request))
            ->assertRedirect(route('peminjamen.index'))
            ->assertSessionHas('success');

        $this->assertSame(1, $book->fresh()->stok);
        $this->assertSame('rejected', $request->fresh()->approval_status);

        $this->actingAs($student)
            ->post(route('siswa.pinjam', $book))
            ->assertRedirect(route('siswa.peminjaman'))
            ->assertSessionHas('success');

        $this->assertSame(1, Peminjaman::where('siswa_id', $siswa->id)->where('approval_status', 'pending')->count());
    }

    public function test_student_cannot_approve_a_borrow_request(): void
    {
        [$student, $siswa, $book] = $this->createStudentAndBook();
        $request = $this->createPendingRequest($siswa, $book);

        $this->actingAs($student)
            ->patch(route('peminjamen.approve', $request))
            ->assertForbidden();

        $this->assertSame('pending', $request->fresh()->approval_status);
        $this->assertSame(1, $book->fresh()->stok);
    }

    public function test_admin_cannot_approve_request_when_stock_is_unavailable(): void
    {
        [, $siswa, $book] = $this->createStudentAndBook();
        $admin = User::factory()->create(['role' => 'admin']);
        $firstRequest = $this->createPendingRequest($siswa, $book);
        $secondRequest = $this->createPendingRequest($siswa, $book);

        $this->actingAs($admin)
            ->patch(route('peminjamen.approve', $firstRequest))
            ->assertRedirect(route('peminjamen.index'));

        $this->actingAs($admin)
            ->from(route('peminjamen.index'))
            ->patch(route('peminjamen.approve', $secondRequest))
            ->assertRedirect(route('peminjamen.index'))
            ->assertSessionHas('error', 'Stok buku sudah habis. Permintaan belum dapat disetujui.');

        $this->assertSame(0, $book->fresh()->stok);
        $this->assertSame('pending', $secondRequest->fresh()->approval_status);
    }

    private function createStudentAndBook(): array
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'nis' => '20261125',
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
            'judul' => 'Buku Persetujuan',
            'penulis' => 'Penulis',
            'isbn' => '9780000000420',
            'stok' => 1,
            'status' => 'tersedia',
        ]);

        return [$user, $siswa, $book];
    }

    private function createPendingRequest(Siswa $siswa, Book $book): Peminjaman
    {
        return Peminjaman::create([
            'book_id' => $book->id,
            'siswa_id' => $siswa->id,
            'tanggal_pinjam' => today()->subDays(3),
            'tanggal_kembali' => today()->addDays(4),
            'status' => 'dipinjam',
            'approval_status' => 'pending',
        ]);
    }
}
