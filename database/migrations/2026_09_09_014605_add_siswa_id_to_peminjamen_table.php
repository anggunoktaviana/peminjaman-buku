<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            // Hapus kolom nama_peminjam dan email_peminjam
            $table->dropColumn(['nama_peminjam', 'email_peminjam']);
            
            // Tambah foreign key ke siswa
            $table->foreignId('siswa_id')->after('book_id')->constrained('siswas')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->string('nama_peminjam');
            $table->string('email_peminjam');
            $table->dropForeign(['siswa_id']);
            $table->dropColumn('siswa_id');
        });
    }
};