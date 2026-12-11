<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    private const FINE_PER_DAY = 2000;

    protected $fillable = [
        'book_id',
        'siswa_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'approval_status',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_dikembalikan' => 'date',
        'denda' => 'integer',
        'denda_dibayar_at' => 'datetime',
    ];

    // Relasi ke buku
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function isOverdue(): bool
    {
        return $this->approval_status === 'approved'
            && $this->tanggal_kembali->isBefore(today())
            && $this->status === 'dipinjam';
    }

    public function calculateFineAmount(?CarbonInterface $returnedAt = null): int
    {
        $returnedAt = $returnedAt
            ? Carbon::parse($returnedAt)->startOfDay()
            : today();
        $dueDate = $this->tanggal_kembali->copy()->startOfDay();
        $daysLate = max(0, (int) $dueDate->diffInDays($returnedAt, false));

        return $daysLate * self::FINE_PER_DAY;
    }

    public function currentFineAmount(): int
    {
        if ($this->approval_status !== 'approved') {
            return 0;
        }

        if ($this->status === 'dikembalikan') {
            return (int) $this->denda;
        }

        return $this->calculateFineAmount();
    }

    public function markReturned(?CarbonInterface $returnedAt = null): void
    {
        $returnedAt = $returnedAt ? Carbon::parse($returnedAt) : now();

        $this->forceFill([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => $returnedAt->toDateString(),
            'denda' => $this->calculateFineAmount($returnedAt),
        ])->save();
    }
}