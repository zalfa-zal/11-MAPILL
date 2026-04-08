<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk menambah kolom user_id.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Menambahkan kolom user_id setelah kolom id
            // constrained() otomatis menghubungkan ke tabel users
            // onDelete('cascade') artinya jika user dihapus, event-nya juga terhapus
            $table->foreignId('user_id')
                  ->after('id')
                  ->nullable() // Gunakan nullable jika sudah ada data lama di tabel events
                  ->constrained()
                  ->onDelete('cascade');
        });
    }

    /**
     * Batalkan migration (Rollback).
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Hapus foreign key dulu baru hapus kolomnya
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};