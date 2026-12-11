<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('user_name')->nullable();      // cache nama user
            $table->string('action');                     // created, updated, deleted, login, logout
            $table->string('model')->nullable();          // Book, Siswa, Peminjaman
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('description');                // "Menambahkan buku: Laravel untuk Pemula"
            $table->json('properties')->nullable();       // data lama / baru
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['model', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};