<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->date('tanggal_dikembalikan')->nullable()->after('tanggal_kembali');
            $table->unsignedInteger('denda')->default(0)->after('tanggal_dikembalikan');
            $table->timestamp('denda_dibayar_at')->nullable()->after('denda');
        });
    }

    public function down(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->dropColumn(['tanggal_dikembalikan', 'denda', 'denda_dibayar_at']);
        });
    }
};
