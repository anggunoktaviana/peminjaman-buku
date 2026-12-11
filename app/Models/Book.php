<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'isbn',
        'stok',
        'foto',
        'status',
        'kategori',
        'deskripsi'
    ];

    // ===== RELASI =====

    // Relasi ke peminjaman (buku ini dipinjam di transaksi mana saja)
    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }

    // ✅ Relasi ke rating (buku ini punya berapa rating)
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // Accessor untuk mendapatkan URL foto
    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path($this->foto))) {
            return asset($this->foto);
        }
        return $this->getDefaultFoto();
    }

    // Default foto jika tidak ada
    public function getDefaultFoto()
    {
        $colors = ['667eea', '764ba2', 'f093fb', '4facfe', '43e97b', 'fa709a', 'fee140', 'a8edea', 'fbc2eb', 'a18cd1'];
        $color = $colors[array_rand($colors)];
        $text = strtoupper(substr($this->judul, 0, 2));

        return "https://ui-avatars.com/api/?name={$text}&background={$color}&color=fff&size=200&font-size=0.5";
    }

    // ===== HELPER METHODS =====

    public function isAvailable()
    {
        return $this->stok > 0 && $this->status === 'tersedia';
    }

    // Cek apakah buku ini sedang dipinjam (ada transaksi aktif)
    public function isCurrentlyBorrowed()
    {
        return $this->peminjamen()
            ->where('approval_status', 'approved')
            ->where('status', 'dipinjam')
            ->exists();
    }

    public function decrementStok()
    {
        $this->stok--;
        if ($this->stok <= 0) {
            $this->status = 'dipinjam';
        }
        $this->save();
    }

    public function incrementStok()
    {
        $this->stok++;
        if ($this->stok > 0) {
            $this->status = 'tersedia';
        }
        $this->save();
    }
}