<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'siswa_id',
        'book_id',
        'rating',
        'ulasan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public static function rataRata()
    {
        return self::avg('rating') ?? 0;
    }

    public static function bintang(): float
    {
        return round(self::rataRata(), 1);
    }
}