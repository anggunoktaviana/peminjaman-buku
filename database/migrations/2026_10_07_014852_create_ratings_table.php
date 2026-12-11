<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->onDelete('set null');
            $table->foreignId('book_id')->nullable()->constrained('books')->onDelete('set null');
            $table->tinyInteger('rating')->unsigned(); // 1-5
            $table->text('ulasan')->nullable();
            $table->timestamps();

            $table->index('rating');
            $table->index(['book_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};