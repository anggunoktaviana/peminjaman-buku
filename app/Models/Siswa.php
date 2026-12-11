<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'alamat',
        'no_telepon',
        'email',
        'tanggal_lahir',
        'foto',
        'status'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi ke peminjaman
    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }

    // Relasi ke buku melalui peminjaman
    public function books()
    {
        return $this->belongsToMany(Book::class, 'peminjamen')
                    ->withPivot('tanggal_pinjam', 'tanggal_kembali', 'status')
                    ->withTimestamps();
    }

    // Cek apakah siswa aktif
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    // Scope untuk siswa aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    // Get full name with NIS
    public function getFullNameAttribute()
    {
        return $this->nis . ' - ' . $this->nama;
    }

    // Get umur
    public function getUmurAttribute()
    {
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->age;
        }
        return null;
    }
}